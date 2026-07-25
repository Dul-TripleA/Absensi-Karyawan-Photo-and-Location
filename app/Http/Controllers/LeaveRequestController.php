<?php

namespace App\Http\Controllers;

use App\Models\ApprovalWorkflow;
use App\Models\Employee;
use App\Models\LeaveApproval;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class LeaveRequestController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'employee_code'        => 'required',
                'leave_type_id'        => 'required|exists:leave_types,id',
                'other_leave_type'     => 'nullable|string|max:255',
                'start_date'           => 'required|date',
                'end_date'             => 'required|date|after_or_equal:start_date',
                'total_days'           => 'required|integer|min:1',
                'replacement_employee' => 'required|string|max:255',
                'emergency_contact'    => 'required|string|max:20',
                'emergency_address'    => 'required|string',
                'reason'               => 'required|string',
                'medical_attachment'   => 'nullable|mimes:jpg,jpeg,png,pdf|max:4096',
                'signature'            => 'required',
            ]);

            DB::transaction(function () use ($request) {

                /*
            |--------------------------------------------------------------------------
            | Upload Lampiran
            |--------------------------------------------------------------------------
            */

                $attachment = null;

                if ($request->hasFile('medical_attachment')) {

                    $attachment = $request
                        ->file('medical_attachment')
                        ->store('leave-attachments', 'public');
                }

                /*
            |--------------------------------------------------------------------------
            | Simpan Signature
            |--------------------------------------------------------------------------
            */

                $signature = null;

                if (preg_match('/^data:image\/(\w+);base64,/', $request->signature)) {

                    $image = preg_replace(
                        '/^data:image\/\w+;base64,/',
                        '',
                        $request->signature
                    );

                    $image = str_replace(' ', '+', $image);

                    $fileName = Str::uuid() . '.png';

                    Storage::disk('public')->put(
                        'signatures/' . $fileName,
                        base64_decode($image)
                    );

                    $signature = 'signatures/' . $fileName;
                }

                /*
            |--------------------------------------------------------------------------
            | Simpan Pengajuan
            |--------------------------------------------------------------------------
            */

                $leave = LeaveRequest::create([

                    'employee_code'        => $request->employee_code,
                    'leave_type_id'        => $request->leave_type_id,
                    'other_leave_type'     => $request->other_leave_type,
                    'start_date'           => $request->start_date,
                    'end_date'             => $request->end_date,
                    'total_days'           => $request->total_days,
                    'replacement_employee' => $request->replacement_employee,
                    'emergency_contact'    => $request->emergency_contact,
                    'emergency_address'    => $request->emergency_address,
                    'reason'               => $request->reason,
                    'medical_attachment'   => $attachment,
                    'signature'            => $signature,
                    'status'               => 'Pending',
                    'current_step'         => 1,
                ]);

                /*
            |--------------------------------------------------------------------------
            | Generate Approval
            |--------------------------------------------------------------------------
            */

                $workflows = ApprovalWorkflow::where(
                    'leave_type_id',
                    $request->leave_type_id
                )
                    ->orderBy('step')
                    ->get();

                if ($workflows->isEmpty()) {
                    throw new \Exception('Approval Workflow belum dibuat.');
                }

                foreach ($workflows as $workflow) {

                    $approver = Employee::where(
                        'division_id',
                        $workflow->division_id
                    )->first();

                    if (!$approver) {
                        throw new \Exception(
                            "Tidak ada approver untuk division {$workflow->division_id}"
                        );
                    }

                    LeaveApproval::create([

                        'leave_request_id' => $leave->id,

                        // sesuaikan dengan nama kolom di tabel leave_approvals
                        'approver_id' => $approver->user_id,

                        'step' => $workflow->step,

                        'status' => 'Pending',

                    ]);
                }
            });

            return redirect()
                ->route('dashboard_absensi')
                ->with('success', 'Pengajuan cuti berhasil dikirim.');
        } catch (\Exception $e) {
    return redirect()
        ->route('dashboard_absensi')
        ->with('error', 'Pengajuan cuti gagal dikirim: ' . $e->getMessage());
}
    }

    public function leaveRequest()
    {
        return view('admin.leaveRequest');
    }

    public function data(Request $request)
    {
        $query = LeaveApproval::query()
            ->join('leave_requests', 'leave_requests.id', '=', 'leave_approvals.leave_request_id')
            ->join('employees', 'employees.employee_code', '=', 'leave_requests.employee_code')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->select([
                'leave_approvals.id',
                'leave_approvals.leave_request_id',
                'leave_approvals.step',
                'leave_approvals.approver_id',
                'leave_approvals.status',

                'leave_requests.start_date',
                'leave_requests.end_date',
                'leave_requests.total_days',

                'employees.employee_code',

                'users.name as employee_name',

                'leave_types.leave_type',
            ]);
            
            if (Auth::user()->role !== 'superadmin') {
                $query->where('leave_approvals.approver_id', Auth::id());
            }
            
            $query->orderByDesc('leave_requests.created_at');

        // if ($request->filled('status')) {
        //     $query->where('leave_approvals.status', $request->status);
        // }

        return DataTables::of($query)

            ->addIndexColumn()

            ->addColumn('date', function ($row) {

                return \Carbon\Carbon::parse($row->start_date)->format('d M Y')
                    . ' - ' .
                    \Carbon\Carbon::parse($row->end_date)->format('d M Y');
            })

            ->editColumn('status', function ($row) {
                
                

                if ($row->status == 'Pending') {
                    return '<span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-medium">Pending</span>';
                }

                if ($row->status == 'Approved') {
                    return '<span class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-medium">Approved</span>';
                }

                if ($row->status == 'Rejected') {
                    return '<span class="px-2 py-1 rounded-full bg-red-100 text-red-700 text-xs font-medium">Rejected</span>';
                }

                return $row->status;
            })

            ->addColumn('action', function ($row) {

                $buttons = '
        <a href="' . route('hrd.leave_request.show', $row->leave_request_id) . '"
            class="inline-flex items-center px-3 py-2 rounded-lg bg-white border border-blue-600 text-blue-600 hover:bg-blue-700 hover:text-white"
            title="Detail">
            <i class="fa-solid fa-eye"></i>
        </a>
    ';

                if ($row->status === 'Approved') {
                    $buttons .= '
        <a href="' . route('hrd.leave_request.print', $row->leave_request_id) . '"
            target="_blank"
            class="inline-flex items-center px-3 py-2 rounded-lg bg-white border border-red-600 text-red-600 hover:bg-red-700 hover:text-white ml-2"
            title="Cetak PDF">
            <i class="fa-solid fa-file-pdf"></i>
        </a>
    ';
                }


                if (
                    $row->status === 'Pending' &&
                    Auth::user()->role !== 'superadmin'
                ) {
                    $buttons .= '
                        <a href="' . route('hrd.leave_request.approved', $row->leave_request_id) . '"
                            class="btn-approve inline-flex items-center px-3 py-2 rounded-lg border border-green-600 text-green-600 hover:bg-green-700 hover:text-white"
                            title="Approve Request">
                            <i class="fa-regular fa-square-check"></i>
                        </a>
                
                        <a href="' . route('hrd.leave_request.rejected', $row->leave_request_id) . '"
                            class="btn-reject inline-flex items-center px-3 py-2 rounded-lg border border-red-600 text-red-600 hover:bg-red-700 hover:text-white"
                            title="Reject Request">
                            <i class="fa-solid fa-square-xmark"></i>
                        </a>
                    ';
                }

                return '<div class="flex items-center justify-center gap-2">' . $buttons . '</div>';
            })

            ->rawColumns([
                'status',
                'action'
            ])

            ->make(true);
    }

    public function show($id)
    {
        $leave = LeaveRequest::query()
            ->join('employees', 'employees.employee_code', '=', 'leave_requests.employee_code')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->join('leave_approvals', 'leave_approvals.leave_request_id', '=', 'leave_requests.id')
            ->join('divisions', 'divisions.id', '=', 'employees.division_id')
            ->select(
                'leave_requests.*',
                'employees.employee_code',
                'employees.base_location',
                'users.name as employee_name',
                'leave_types.leave_type',
                'divisions.division_name',
                'leave_approvals.*'
            )
            ->where('leave_requests.id', $id)
            ->firstOrFail();
        // dd($leave);

        $approvals = LeaveRequest::query()
            ->join('employees', 'employees.employee_code', '=', 'leave_requests.employee_code')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->join('leave_approvals', 'leave_approvals.leave_request_id', '=', 'leave_requests.id')
            ->join('divisions', 'divisions.id', '=', 'employees.division_id')
            ->select(
                'leave_requests.*',
                'employees.employee_code',
                'employees.base_location',
                'users.name as employee_name',
                'leave_types.leave_type',
                'divisions.division_name',
                'leave_approvals.*'
            )
            ->where('leave_requests.id', $id)
            ->get();

        $approvalStep1 = $approvals->firstWhere('step', 1);
        $approvalStep2 = $approvals->firstWhere('step', 2);
        $approvalStep3 = $approvals->firstWhere('step', 3);

        $approversHeadOffice = LeaveApproval::query()
            ->join('users', 'users.id', '=', 'leave_approvals.approver_id')
            ->where('leave_approvals.leave_request_id', $id)
            ->where('leave_approvals.step', 1)
            ->select('users.name as approver_name', 'leave_approvals.*')
            ->first();

        $approverHRD = LeaveApproval::query()
            ->join('users', 'users.id', '=', 'leave_approvals.approver_id')
            ->where('leave_approvals.leave_request_id', $id)
            ->where('leave_approvals.step', 2)
            ->select('users.name as approver_name', 'leave_approvals.*')
            ->first();
        $approverCD = LeaveApproval::query()
            ->join('users', 'users.id', '=', 'leave_approvals.approver_id')
            ->where('leave_approvals.leave_request_id', $id)
            ->where('leave_approvals.step', 3)
            ->select('users.name as approver_name', 'leave_approvals.*')
            ->first();

        $leaveTypes = LeaveType::orderBy('id')->get();

        return view('admin.pdf.showLeaveRequest', compact(
            'leave',
            'approvalStep1',
            'approvalStep2',
            'approvalStep3',
            'approvals',
            'leaveTypes',
            'approversHeadOffice',
            'approverHRD',
            'approverCD'
        ));
    }


    public function ManagerShowReq($id)
    {
        $leave = LeaveRequest::query()
            ->join('employees', 'employees.employee_code', '=', 'leave_requests.employee_code')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->join('leave_approvals', 'leave_approvals.leave_request_id', '=', 'leave_requests.id')
            ->join('divisions', 'divisions.id', '=', 'employees.division_id')
            ->select(
                'leave_requests.*',
                'employees.employee_code',
                'employees.base_location',
                'users.name as employee_name',
                'leave_types.leave_type',
                'divisions.division_name',
                'leave_approvals.*'
            )
            ->where('leave_requests.id', $id)
            ->firstOrFail();
        // dd($leave);

        $approvals = LeaveRequest::query()
            ->join('employees', 'employees.employee_code', '=', 'leave_requests.employee_code')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->join('leave_approvals', 'leave_approvals.leave_request_id', '=', 'leave_requests.id')
            ->join('divisions', 'divisions.id', '=', 'employees.division_id')
            ->select(
                'leave_requests.*',
                'employees.employee_code',
                'employees.base_location',
                'users.name as employee_name',
                'leave_types.leave_type',
                'divisions.division_name',
                'leave_approvals.*'
            )
            ->where('leave_requests.id', $id)
            ->get();

        $approvalStep1 = $approvals->firstWhere('step', 1);
        $approvalStep2 = $approvals->firstWhere('step', 2);
        $approvalStep3 = $approvals->firstWhere('step', 3);

        $approversHeadOffice = LeaveApproval::query()
            ->join('users', 'users.id', '=', 'leave_approvals.approver_id')
            ->where('leave_approvals.leave_request_id', $id)
            ->where('leave_approvals.step', 1)
            ->select('users.name as approver_name', 'leave_approvals.*')
            ->first();

        $approverHRD = LeaveApproval::query()
            ->join('users', 'users.id', '=', 'leave_approvals.approver_id')
            ->where('leave_approvals.leave_request_id', $id)
            ->where('leave_approvals.step', 2)
            ->select('users.name as approver_name', 'leave_approvals.*')
            ->first();
        $approverCD = LeaveApproval::query()
            ->join('users', 'users.id', '=', 'leave_approvals.approver_id')
            ->where('leave_approvals.leave_request_id', $id)
            ->where('leave_approvals.step', 3)
            ->select('users.name as approver_name', 'leave_approvals.*')
            ->first();

        $leaveTypes = LeaveType::orderBy('id')->get();

        return view('admin.pdf.ManagerShowLeaveRequest', compact(
            'leave',
            'approvalStep1',
            'approvalStep2',
            'approvalStep3',
            'approvals',
            'leaveTypes',
            'approversHeadOffice',
            'approverHRD',
            'approverCD'
        ));
    }


    // DATA TABEL LEAVE REQ PER OFFICE

    public function leavesReqData(Request $request)
    {
        $query = LeaveApproval::query()
            ->join('leave_requests', 'leave_requests.id', '=', 'leave_approvals.leave_request_id')
            ->join('employees', 'employees.employee_code', '=', 'leave_requests.employee_code')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->select([
                'leave_approvals.id',
                'leave_approvals.leave_request_id',
                'leave_approvals.step',
                'leave_approvals.approver_id',
                'leave_approvals.status',

                'leave_requests.start_date',
                'leave_requests.end_date',
                'leave_requests.total_days',

                'employees.employee_code',

                'users.name as employee_name',

                'leave_types.leave_type',
            ])
            ->where('leave_approvals.approver_id', Auth::id())
            ->orderByDesc('leave_requests.created_at');

        if ($request->filled('status')) {
            $query->where('leave_approvals.status', $request->status);
        }

        return DataTables::of($query)

            ->addIndexColumn()

            ->addColumn('date', function ($row) {

                return \Carbon\Carbon::parse($row->start_date)->format('d M Y')
                    . ' - ' .
                    \Carbon\Carbon::parse($row->end_date)->format('d M Y');
            })

            ->editColumn('status', function ($row) {

                if ($row->status == 'Pending') {
                    return '<span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-medium">Pending</span>';
                }

                if ($row->status == 'Approved') {
                    return '<span class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-xs font-medium">Approved</span>';
                }

                if ($row->status == 'Rejected') {
                    return '<span class="px-2 py-1 rounded-full bg-red-100 text-red-700 text-xs font-medium">Rejected</span>';
                }

                return $row->status;
            })

            ->addColumn('action', function ($row) {

                $buttons = '
        <a href="' . route('leave_request.show', $row->leave_request_id) . '"
            class="inline-flex items-center px-3 py-2 rounded-lg bg-white border border-blue-600 text-blue-600 hover:bg-blue-700 hover:text-white"
            title="Detail">
            <i class="fa-solid fa-eye"></i>
        </a>
    ';

                if ($row->status === 'Approved') {
                    $buttons .= '
        <a href="' . route('leave_request.print', $row->leave_request_id) . '"
            target="_blank"
            class="inline-flex items-center px-3 py-2 rounded-lg bg-white border border-red-600 text-red-600 hover:bg-red-700 hover:text-white ml-2"
            title="Cetak PDF">
            <i class="fa-solid fa-file-pdf"></i>
        </a>
    ';
                }


                if ($row->status === 'Pending') {

                    $buttons .= '
<a href="' . route('leave_request.approved', $row->leave_request_id) . '"
    class="btn-approve inline-flex items-center px-3 py-2 rounded-lg border border-green-600 text-green-600 hover:bg-green-700 hover:text-white"
    title="Approve Request">
    <i class="fa-regular fa-square-check"></i>
</a>

<a href="' . route('leave_request.rejected', $row->leave_request_id) . '"
    class="btn-reject inline-flex items-center px-3 py-2 rounded-lg border border-red-600 text-red-600 hover:bg-red-700 hover:text-white"
    title="Reject Request">
    <i class="fa-solid fa-square-xmark"></i>
</a>
        ';
                }

                return '<div class="flex items-center justify-center gap-2">' . $buttons . '</div>';
            })

            ->rawColumns([
                'status',
                'action'
            ])

            ->make(true);
    }

    public function ApprovedStatusLeaveRequest($id)
    {
        DB::beginTransaction();

        try {

            $updated = DB::table('leave_approvals')
                ->where('leave_request_id', $id)
                ->where('status', 'Pending')
                ->where('approver_id', Auth::id())
                ->update([
                    'status' => 'Approved',
                    'approved_at' => now(),
                    'updated_at' => now()
                ]);

            if (!$updated) {
                DB::rollBack();

                return redirect()->back()->with('error', 'Data tidak ditemukan atau sudah diproses.');
            }

            // Cek apakah masih ada approval yang Pending
            $pendingApproval = DB::table('leave_approvals')
                ->where('leave_request_id', $id)
                ->where('status', 'Pending')
                ->exists();

            // Jika semua approver sudah approve
            if (!$pendingApproval) {

                DB::table('leave_requests')
                    ->where('id', $id)
                    ->update([
                        'status' => 'Approved',
                        'updated_at' => now()
                    ]);
            }

            DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Leave request berhasil disetujui.');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
    public function RejectedStatusLeaveRequest($id)
    {
        DB::beginTransaction();

        try {

            $updated = DB::table('leave_approvals')
                ->where('leave_request_id', $id)
                ->where('status', 'Pending')
                ->where('approver_id', Auth::id())
                ->update([
                    'status' => 'Rejected',
                    'approved_at' => now(),
                    'updated_at' => now()
                ]);

            if (!$updated) {
                DB::rollBack();

                return redirect()
                    ->back()
                    ->with('error', 'Data tidak ditemukan atau sudah diproses.');
            }

            // Karena ada 1 approver yang reject,
            // langsung ubah status leave request menjadi Rejected
            DB::table('leave_requests')
                ->where('id', $id)
                ->update([
                    'status' => 'Rejected',
                    'updated_at' => now()
                ]);

            DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Leave request berhasil ditolak.');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function print($id)
    {
        $leave = LeaveRequest::query()
            ->join('employees', 'employees.employee_code', '=', 'leave_requests.employee_code')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->join('leave_approvals', 'leave_approvals.leave_request_id', '=', 'leave_requests.id')
            ->join('divisions', 'divisions.id', '=', 'employees.division_id')
            ->select(
                'leave_requests.*',
                'employees.employee_code',
                'employees.base_location',
                'users.name as employee_name',
                'leave_types.leave_type',
                'divisions.division_name',
                'leave_approvals.*'
            )
            ->where('leave_requests.id', $id)
            ->firstOrFail();
        // dd($leave);

        $approvals = LeaveRequest::query()
            ->join('employees', 'employees.employee_code', '=', 'leave_requests.employee_code')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->join('leave_types', 'leave_types.id', '=', 'leave_requests.leave_type_id')
            ->join('leave_approvals', 'leave_approvals.leave_request_id', '=', 'leave_requests.id')
            ->join('divisions', 'divisions.id', '=', 'employees.division_id')
            ->select(
                'leave_requests.*',
                'employees.employee_code',
                'employees.base_location',
                'users.name as employee_name',
                'leave_types.leave_type',
                'divisions.division_name',
                'leave_approvals.*'
            )
            ->where('leave_requests.id', $id)
            ->get();

        $approvalStep1 = $approvals->firstWhere('step', 1);
        $approvalStep2 = $approvals->firstWhere('step', 2);
        $approvalStep3 = $approvals->firstWhere('step', 3);

        $approversHeadOffice = LeaveApproval::query()
            ->join('users', 'users.id', '=', 'leave_approvals.approver_id')
            ->where('leave_approvals.leave_request_id', $id)
            ->where('leave_approvals.step', 1)
            ->select('users.name as approver_name', 'leave_approvals.*')
            ->first();

        $approverHRD = LeaveApproval::query()
            ->join('users', 'users.id', '=', 'leave_approvals.approver_id')
            ->where('leave_approvals.leave_request_id', $id)
            ->where('leave_approvals.step', 2)
            ->select('users.name as approver_name', 'leave_approvals.*')
            ->first();
        $approverCD = LeaveApproval::query()
            ->join('users', 'users.id', '=', 'leave_approvals.approver_id')
            ->where('leave_approvals.leave_request_id', $id)
            ->where('leave_approvals.step', 3)
            ->select('users.name as approver_name', 'leave_approvals.*')
            ->first();

        $leaveTypes = LeaveType::orderBy('id')->get();

        $pdf = Pdf::loadView('admin.pdf.leaveRequest', compact(
            'leave',
            'approvalStep1',
            'approvalStep2',
            'approvalStep3',
            'approvals',
            'leaveTypes',
            'approversHeadOffice',
            'approverHRD',
            'approverCD'
        ));

        return $pdf->stream('admin.pdf.leaveRequest');
        // atau
        // return $pdf->download('leave-request.pdf');
    }
}
