<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Division;

class EmployeeController extends Controller
{
    public function create()
    {
        $divisions = Division::all();
        return view('employee_register', compact('divisions'));
    }

        public function store(Request $request)
    {
        $request->validate(
            [
                'employee_code' => 'required|string|max:50|unique:employees,employee_code',
                'division_id'   => 'required|exists:divisions,id',
                'base_location' => 'required|string|max:100',
                'photo'         => 'required|image|max:5120',
            ],
            [
                'employee_code.required' => 'Kode karyawan wajib diisi.',
                'employee_code.unique'   => 'Kode karyawan sudah digunakan.',
                'employee_code.max'      => 'Kode karyawan maksimal 50 karakter.',
    
                'division_id.required'   => 'Divisi wajib dipilih.',
                'division_id.exists'     => 'Divisi yang dipilih tidak valid.',
    
                'base_location.required' => 'Lokasi kerja wajib diisi.',
                'base_location.max'      => 'Lokasi kerja maksimal 100 karakter.',
    
                'photo.required'         => 'Foto wajib diunggah.',
                'photo.image'            => 'File yang diunggah harus berupa gambar.',
                'photo.max'              => 'Ukuran foto tidak boleh melebihi 5 MB.',
            ]
        );
    
        // Cek apakah user sudah memiliki data karyawan
        $employee = Employee::where('user_id', Auth::id())->first();
    
        if ($employee) {
            return back()->with('error', 'Data karyawan sudah pernah dibuat.');
        }
        
        if (in_array($request->division_id, [1, 2])) {
            User::where('id', Auth::id())->update([
                'role' => 'admin',
            ]);
        }
    
        // Upload foto
        $photo = null;
    
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('employees', 'public');
        }
    
        // Simpan data
        Employee::create([
            'user_id'       => Auth::id(),
            'employee_code' => $request->employee_code,
            'division_id'   => $request->division_id,
            'base_location' => $request->base_location,
            'photo'         => $photo,
        ]);
    
        return redirect()
            ->route('waiting.verification')
            ->with('success', 'Data karyawan berhasil dikirim dan sedang menunggu verifikasi HRD.');
    }

    public function waiting_verification()
    {
        $user = Auth::user();

        if ($user->status === 'active') {
            return redirect()->route('dashboard_absensi');
        }

        return view('waiting_verification');
    }


    public function employees()
    {
        return view('admin.employees');
    }

    public function employeesData()
    {
        $employees = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->join('divisions', 'divisions.id', '=', 'employees.division_id')
            ->whereNull('employees.deleted_at')
            ->where('users.role', '!=', 'admin')
            ->select(
                'employees.id as id',
                'employees.employee_code as employee_code',
                'employees.base_location as base_location',
                'employees.photo as photo',
                'employees.join_date as join_date',
                'users.name as name',
                'users.email',
                'users.status',
                'divisions.division_name as division_name'
            );
            
       

        return DataTables::of($employees)

            ->filterColumn('user_name', function ($query, $keyword) {
                $query->whereRaw('LOWER(users.name) LIKE ?', ["%" . strtolower($keyword) . "%"]);
            })

            ->filterColumn('email', function ($query, $keyword) {
                $query->whereRaw('LOWER(users.email) LIKE ?', ["%" . strtolower($keyword) . "%"]);
            })

            ->addColumn('employee', function ($row) {


                $photo = $row->photo
                    ? asset('storage/' . $row->photo)
                    : asset('images/default-avatar.png');

                return '
    <div class="flex items-center gap-3">

        <img
            src="' . $photo . '"
            alt="' . $row->name . '"
            class="w-12 h-12 rounded-full object-cover border border-gray-200"
        >

        <div>
            <p class="font-semibold text-gray-900">
                ' . $row->name . '
            </p>

            <p class="text-gray-500 text-xs">
                ' . $row->email . '
            </p>
        </div>

    </div>
            ';
            })

            ->editColumn('join_date', function ($row) {
                return Carbon::parse($row->join_date)
                    ->format('d F Y');
            })

            ->addColumn('status_badge', function ($row) {

                if ($row->status == 'active') {
                    return '<span class="px-4 py-1.5 rounded-full border border-green-600 text-green-700 bg-green-50 text-sm">
                            Active
                        </span>';
                }

                if ($row->status == 'waiting') {
                    return '<span class="px-4 py-1.5 rounded-full border border-yellow-600 text-yellow-700 bg-yellow-50 text-sm">
                            Waiting
                        </span>';
                }

                return '<span class="px-4 py-1.5 rounded-full border border-red-600 text-red-700 bg-red-50 text-sm">
                        Inactive
                    </span>';
            })

            ->addColumn('action', function ($row) {

                return '
<div class="flex items-center gap-2">

    <!-- View -->
        <button
            data-id="' . $row->id . '"
            class="viewEmployee w-10 h-10 flex items-center justify-center rounded-xl border border-blue-200 text-blue-600 hover:bg-blue-50"
            title="Lihat">
            <i class="fa-solid fa-eye"></i>
        </button>

        <a href="' . route('hrd.employee.edit', $row->id) . '"
            class="w-10 h-10 flex items-center justify-center rounded-xl border border-yellow-200 text-yellow-600 hover:bg-yellow-50"
            title="Edit">
            <i class="fa-solid fa-pen"></i>
        </a>

        <button
            data-id="' . $row->id . '"
            class="deleteBtn w-10 h-10 flex items-center justify-center rounded-xl border border-red-200 text-red-600 hover:bg-red-50"
            title="Hapus">
            <i class="fa-solid fa-trash"></i>
        </button>

</div>
            ';
            })

            ->rawColumns([
                'employee',
                'status_badge',
                'action'
            ])

            ->make(true);
    }

    public function changeStatus(Request $request, $id)
    {
        DB::table('users')
            ->where('id', $id)
            ->update([
                'status' => $request->status
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Employee status has been updated successfully.'
        ]);
    }

    public function detail($id)
    {
        $employee = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select(
                'employees.*',
                'users.name',
                'users.email',
                'users.status'
            )
            ->where('employees.id', $id)
            ->first();

        return response()->json($employee);
    }

    public function edit(Employee $employee)
    {

        return view('admin.editDataEmployee', compact('employee'));
    }


    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'employee_code' => 'required|max:255',
            'division_id' => 'required|max:255',
            'base_location' => 'required|max:255',
            'phone' => 'nullable|max:255',
            'join_date' => 'required|date',
            'birth_date' => 'required|date',
            'address' => 'nullable|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {

            // Hapus foto lama
            if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
                Storage::disk('public')->delete($employee->photo);
            }

            $data['photo'] = $request->file('photo')
                ->store('employees', 'public');
        }

        $employee->update($data);

        return redirect()
            ->route('hrd.employee.edit', $employee->id)
            ->with('success', 'Data employee berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        // Update status user menjadi inactive
        User::where('id', $employee->user_id)
            ->update([
                'status' => 'inactive'
            ]);

        $employee->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee berhasil dipindahkan ke trash'
        ]);
    }
}
