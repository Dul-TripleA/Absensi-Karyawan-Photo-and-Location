<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\WorkType;
use App\Models\LeaveType;
use App\Models\LeaveRequest;
use App\Models\LeaveApproval;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function dashboard_absensi()
    {
        $todayAttendance = Attendance::where('user_id', Auth::id())
            ->whereDate('created_at', Carbon::today())
            ->first();
        $user = Db::table('users')
            ->join('employees', 'users.id', '=', 'employees.user_id')
            ->join('divisions', 'divisions.id', '=', 'employees.division_id')
            ->select(
                'users.name',
                'users.email',
                'users.status',
                'employees.employee_code',
                'divisions.division_name'
            )
            ->where('users.id', Auth::id())
            ->first();

        return view('dashboard_absensi', compact('todayAttendance', 'user'));
    }



    public function checkIn()
    {
        $workTypes = WorkType::all();
        $now = Carbon::now('Asia/Jakarta');

        $startTime = Carbon::today('Asia/Jakarta')->setTime(8, 30);
        $endTime   = Carbon::today('Asia/Jakarta')->setTime(10, 30);

        // Sebelum jam 08:30 tidak boleh check-in
        if ($now->lt($startTime)) {
            return redirect()
                ->route('dashboard_absensi')
                ->with('error', 'Check In hanya dapat dilakukan mulai pukul 08:30 WIB.');
        }

        // Status terlambat
        $isLate = $now->gt($endTime);

        return view('attendance.check-in', compact(
            'workTypes',
            'isLate'
        ));
    }

    public function checkOut()
    {
        $now = Carbon::now('Asia/Jakarta');

        if (!$now->between(
            Carbon::today('Asia/Jakarta')->setTime(8, 30),
            Carbon::today('Asia/Jakarta')->setTime(23, 59)
        )) {
            return redirect()->route('dashboard_absensi')
                ->with('error', 'Check In hanya dapat dilakukan pukul 08:30 - 23:30 WIB.');
        }

        $attendance = Attendance::where('user_id', Auth::id())
            ->whereDate('created_at', today())
            ->first();

        return view('attendance.check-out');
    }

    public function leave_request()
    {
        $leaveTypes = LeaveType::all();
        $employee = Employee::where('user_id', Auth::id())->first();
        return view('attendance.permission', compact('leaveTypes', 'employee'));
    }



    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'photo'        => 'required|string',
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
            'city_name'    => 'required|string|max:255',
            'notes'        => 'nullable|string|max:500',
            'work_type_id' => 'required|exists:worktype,id',
            'to_do' => 'nullable|string|max:5000',
        ]);

        $checkInTime = Carbon::now('Asia/Jakarta');
        $date = $checkInTime->toDateString();

        // Status Check In
        $lateLimit = Carbon::today('Asia/Jakarta')->setTime(10, 30);

        $checkinStatus = $checkInTime->lte($lateLimit)
            ? 'On Time'
            : 'Late';

        // Ambil negara dari koordinat
        $country = null;

        try {

            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'AttendanceApp/1.0'
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat'    => $request->latitude,
                    'lon'    => $request->longitude,
                ]);

            if ($response->successful()) {
                $country = data_get($response->json(), 'address.country');
            }
        } catch (\Exception $e) {
            // Abaikan jika gagal mengambil negara
            $country = null;
        }

        $photoPath = null;

        if ($request->photo) {

            // Hilangkan prefix base64
            $image = preg_replace('/^data:image\/\w+;base64,/', '', $request->photo);

            $image = str_replace(' ', '+', $image);

            $imageData = base64_decode($image);

            $fileName = 'attendance/' . uniqid('clockin_') . '.jpg';

            Storage::disk('public')->put($fileName, $imageData);

            $photoPath = $fileName;
        }

        try {

            Attendance::create([
                'user_id'          => Auth::id(),
                'photo'            => $photoPath,
                'latitude'         => $request->latitude,
                'longitude'        => $request->longitude,
                'city_name'        => $request->city_name,
                'notes'            => $request->notes,
                'id_work_type'     => $request->work_type_id,
                'check_in_time'    => $checkInTime,
                'check_out_time'   => null,
                'country'          => $country,
                'date'             => $date,
                'checkin_status'   => $checkinStatus,
                'status'           => 'checkin',
                'to_do'            => $request->to_do
            ]);

            $message = $checkinStatus === 'Late'
                ? 'Check-in berhasil, namun Anda tercatat terlambat.'
                : 'Check-in berhasil dilakukan.';

            return redirect()
                ->route('dashboard_absensi')
                ->with('success', $message);
        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Gagal melakukan check-in: ' . $e->getMessage()
            );
        }
    }

    public function checkOutStore(Request $request)
    {
        $request->validate([
            'photo'        => 'required|string',
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
            'city_name'    => 'required|string|max:255',
            'notes'        => 'nullable|string|max:500',
            'daily_report' => 'required|string|max:5000',
        ]);

        try {

            $checkOutTime = Carbon::now('Asia/Jakarta');
            $date = $checkOutTime->toDateString();

            // Cari absensi hari ini
            $attendance = Attendance::where('user_id', Auth::id())
                ->whereDate('date', $date)
                ->first();

            if (!$attendance) {
                return back()->with(
                    'error',
                    'Data check-in hari ini tidak ditemukan.'
                );
            }

            // Cegah checkout dua kali
            if ($attendance->check_out_time) {
                return back()->with(
                    'error',
                    'Anda sudah melakukan check-out hari ini.'
                );
            }


            /*
        |--------------------------------------------------------------------------
        | Ambil Negara
        |--------------------------------------------------------------------------
        */

            $country = $attendance->country;

            try {

                $response = Http::timeout(10)
                    ->withHeaders([
                        'User-Agent' => 'AttendanceApp/1.0'
                    ])
                    ->get('https://nominatim.openstreetmap.org/reverse', [
                        'format' => 'jsonv2',
                        'lat'    => $request->latitude,
                        'lon'    => $request->longitude,
                    ]);

                if ($response->successful()) {
                    $country = data_get($response->json(), 'address.country');
                }
            } catch (\Exception $e) {
                // Abaikan jika gagal mengambil negara
            }

            /*
|--------------------------------------------------------------------------
| Simpan Foto Baru
|--------------------------------------------------------------------------
*/

            $photoPath = $attendance->photo;

            // Hapus foto lama jika ada
            if ($attendance->photo && Storage::disk('public')->exists($attendance->photo)) {
                Storage::disk('public')->delete($attendance->photo);
            }

            // Simpan foto checkout
            $image = preg_replace('/^data:image\/\w+;base64,/', '', $request->photo);
            $image = str_replace(' ', '+', $image);

            $imageData = base64_decode($image);

            $fileName = 'attendance/' . uniqid('clockout_') . '.jpg';

            Storage::disk('public')->put($fileName, $imageData);

            $photoPath = $fileName;
            
            
            // checkout status
            
            $message = '';

            $onTimeLimit = Carbon::today('Asia/Jakarta')->setTime(16, 30);
            $overtimeLimit = Carbon::today('Asia/Jakarta')->setTime(18, 0);

            if ($checkOutTime->gte($overtimeLimit)) {
                $checkoutStatus = 'Overtime';
            } elseif ($checkOutTime->gte($onTimeLimit)) {
                $checkoutStatus = 'OnTime';
            } else {
                $checkoutStatus = 'Early';
            }

            /*
        |--------------------------------------------------------------------------
        | Update Checkout
        |--------------------------------------------------------------------------
        */

            $attendance->update([
                'photo'              => $photoPath,
                'checkout_latitude'  => $request->latitude,
                'checkout_longitude' => $request->longitude,
                'checkout_city'      => $request->city_name,
                'daily_report'       => $request->daily_report,
                'notes'              => $request->notes,
                'check_out_time'     => $checkOutTime,
                'checkout_status'    => $checkoutStatus,
                'country'            => $country,
                'status'             => 'checkout',
            ]);
            
            
            
            switch ($checkoutStatus) {
                case 'Early':
                    $message = 'Clock out berhasil, namun Anda pulang lebih awal.';
                    break;
            
                case 'On Time':
                    $message = 'Clock out berhasil dilakukan.';
                    break;
            
                case 'Overtime':
                    $message = 'Clock out berhasil. Terima kasih telah menyelesaikan lembur.';
                    break;
            
                default:
                    $message = 'Clock out berhasil dilakukan.';
            }

            
            return redirect()
                ->route('dashboard_absensi')
                ->with('success', $message);
        } 
        // catch (\Exception $e) {

        //     return back()->with(
        //         'error',
        //         'Gagal melakukan check-out: ' . $e->getMessage()
        //     );
        // }
        catch (\Exception $e) {
    dd($e);
}
    }

    public function AttendanceReport(Request $request)
    {
        $type = $request->type ?? 'daily';

        $query = DB::table('attendances')
            ->join('employees', 'attendances.user_id', '=', 'employees.user_id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->join('divisions', 'employees.division_id', '=', 'divisions.id')
            ->where('users.status', 'active')
            ->where('users.role', '!=', 'admin')
            ->select(
                'attendances.*',
                'users.name',
                'employees.employee_code',
                'divisions.division_name as division'
            );


        /*
    |--------------------------------------------------------------------------
    | FILTER HARIAN
    |--------------------------------------------------------------------------
    */

        if ($type == 'daily') {

            $date = $request->date ?? now()->format('Y-m-d');

            $query->whereDate('attendances.date', $date);
        }

        /*
    |--------------------------------------------------------------------------
    | FILTER MINGGUAN
    |--------------------------------------------------------------------------
    */ elseif ($type == 'weekly') {

            $weekInput = $request->week ?? now()->format('Y-\WW');

            [$year, $week] = explode('-W', $weekInput);

            $startDate = \Carbon\Carbon::now()
                ->setISODate($year, $week)
                ->startOfWeek();

            $endDate = $startDate->copy()->endOfWeek();

            $dates = [];

            for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
                $dates[] = $date->format('Y-m-d');
            }

            $employees = DB::table('employees')
                ->join('users', 'employees.user_id', '=', 'users.id')
                ->join('divisions', 'employees.division_id', '=', 'divisions.id')
                ->where('users.status', 'active')
                ->where('users.role', '!=', 'admin')
                ->select(
                    'employees.user_id',
                    'employees.employee_code',
                    'users.name',
                    'divisions.division_name as division'
                )
                ->get();

            $attendances = DB::table('attendances')
                ->whereBetween('date', [
                    $startDate->format('Y-m-d'),
                    $endDate->format('Y-m-d')
                ])
                ->get()
                ->groupBy('user_id');

            $approvedLeaves = DB::table('leave_requests')
                ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
                ->where('leave_requests.status', 'Approved')
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($q) use ($startDate, $endDate) {
                            $q->where('start_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                        });
                })
                ->select(
                    'leave_requests.employee_code',
                    'leave_requests.start_date',
                    'leave_requests.end_date',
                    'leave_types.leave_type'
                )
                ->get();
            $leaveMap = [];

            foreach ($approvedLeaves as $leave) {

                $period = \Carbon\CarbonPeriod::create(
                    $leave->start_date,
                    $leave->end_date
                );

                foreach ($period as $date) {

                    $leaveMap[$leave->employee_code][$date->format('Y-m-d')] = [
                        'status' => 'Leave',
                        'type' => $leave->leave_type,
                    ];
                }
            }

            return view(
                'admin.attendanceReport',
                compact(
                    'type',
                    'employees',
                    'attendances',
                    'dates',
                    'startDate',
                    'endDate',
                    'leaveMap'
                )
            );
        }

        /*
    |--------------------------------------------------------------------------
    | FILTER BULANAN
    |--------------------------------------------------------------------------
    */ elseif ($type == 'monthly') {

            $monthInput = $request->month ?? now()->format('Y-m');

            [$year, $month] = explode('-', $monthInput);

            // Periode: 26 bulan sebelumnya - 25 bulan terpilih
            $startDate = \Carbon\Carbon::create($year, $month, 1)
                ->subMonth()
                ->day(26);

            $endDate = \Carbon\Carbon::create($year, $month, 25);

            $dates = [];

            for (
                $date = $startDate->copy();
                $date->lte($endDate);
                $date->addDay()
            ) {
                $dates[] = $date->format('Y-m-d');
            }

            $employees = DB::table('employees')
                ->join('users', 'employees.user_id', '=', 'users.id')
                ->join('divisions', 'employees.division_id', '=', 'divisions.id')
                ->where('users.status', 'active')
                ->where('users.role', '!=', 'admin')
                ->select(
                    'employees.user_id',
                    'employees.employee_code',
                    'divisions.division_name as division',
                    'users.name'
                )
                ->get();

            $attendances = DB::table('attendances')
                ->leftJoin(
                    'worktype',
                    'attendances.id_work_type',
                    '=',
                    'worktype.id'
                )
                ->whereBetween('attendances.date', [
                    $startDate->format('Y-m-d'),
                    $endDate->format('Y-m-d')
                ])
                ->select(
                    'attendances.*',
                    'worktype.work_type as worktype_name'
                )
                ->get();

            $approvedLeaves = DB::table('leave_requests')
                ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
                ->where('leave_requests.status', 'Approved')
                ->where(function ($q) use ($startDate, $endDate) {

                    $q->whereBetween('leave_requests.start_date', [$startDate, $endDate])
                        ->orWhereBetween('leave_requests.end_date', [$startDate, $endDate])
                        ->orWhere(function ($qq) use ($startDate, $endDate) {

                            $qq->where('leave_requests.start_date', '<=', $startDate)
                                ->where('leave_requests.end_date', '>=', $endDate);
                        });
                })
                ->select(
                    'leave_requests.employee_code',
                    'leave_requests.start_date',
                    'leave_requests.end_date',
                    'leave_types.leave_type'
                )
                ->get();

            $leaveMap = [];

            foreach ($approvedLeaves as $leave) {

                $period = \Carbon\CarbonPeriod::create(
                    $leave->start_date,
                    $leave->end_date
                );

                foreach ($period as $date) {

                    $leaveMap[$leave->employee_code][$date->format('Y-m-d')] = [
                        'status' => 'Leave',
                        'type' => $leave->leave_type,
                    ];
                }
            }

            // Tambahkan lokasi
            foreach ($attendances as $attendance) {

                $attendance->location_name = '-';

                if ($attendance->status == 'checkin') {

                    $lat = $attendance->latitude;
                    $lng = $attendance->longitude;
                } elseif ($attendance->status == 'checkout') {

                    $lat = $attendance->checkout_latitude;
                    $lng = $attendance->checkout_longitude;
                } else {

                    // Default gunakan koordinat checkout jika ada
                    $lat = $attendance->checkout_latitude;
                    $lng = $attendance->checkout_longitude;
                }

                // ============================================
                // FIELD WORK
                // ============================================

                if ($attendance->worktype_name == 'Field Work') {

                    $attendance->location_name = 'Field Work';
                }

                // ============================================
                // EMERGENCY RESPONSE
                // ============================================

                elseif ($attendance->worktype_name == 'Emergency Response') {

                    if ($lat && $lng) {

                        $isIndonesia =
                            $lat >= -11 &&
                            $lat <= 6 &&
                            $lng >= 95 &&
                            $lng <= 141;

                        $attendance->location_name = $isIndonesia
                            ? 'ER Nasional'
                            : 'ER Internasional';
                    } else {

                        $attendance->location_name = 'Emergency Response';
                    }
                }

                // ============================================
                // WORK FROM HOME
                // ============================================

                elseif ($attendance->worktype_name == 'Work From Home (WFH)') {

                    $attendance->location_name = 'Work From Home';
                }

                // ============================================
                // BUSINESS TRIP
                // ============================================

                elseif ($attendance->worktype_name == 'Business Trip') {

                    $attendance->location_name = 'Business Trip';
                }

                // ============================================
                // WORK FROM OFFICE (WFO)
                // ============================================

                else {

                    if ($lat && $lng) {

                        // Citra Indah City - Jonggol
                        if (
                            $lat >= -6.50 && $lat <= -6.38 &&
                            $lng >= 107.00 && $lng <= 107.07
                        ) {

                            $attendance->location_name = 'Work From Office';
                        }

                        // Kartosuro - Sukoharjo
                        elseif (
                            $lat >= -7.5750 && $lat <= -7.5300 &&
                            $lng >= 110.7100 && $lng <= 110.7700
                        ) {

                            $attendance->location_name = 'Work From Office';
                        }

                        // Di luar area kantor
                        else {

                            $attendance->location_name = 'Luar Area';
                        }
                    } else {

                        $attendance->location_name = 'Work From Office';
                    }
                }
            }

            $attendanceByUserDate = $attendances->groupBy(function ($item) {
                return $item->user_id . '_' . $item->date;
            });

            foreach ($attendanceByUserDate as $records) {

                // Ada Emergency
                $hasER = $records->contains(function ($r) {
                    return in_array($r->location_name, [
                        'ER Nasional',
                        'ER Internasional'
                    ]);
                });

                // Ada Field Work
                $hasField = $records->contains(function ($r) {
                    return $r->location_name == 'Field Work';
                });

                // Ada Hadir (Checkin / Checkout)
                $hasPresent = $records->contains(function ($r) {
                    return in_array($r->status, [
                        'checkin',
                        'checkout'
                    ]);
                });

                foreach ($records as $record) {

                    $record->hide = false;

                    /*
        |--------------------------------------------------------------------------
        | Emergency vs Field Work
        |--------------------------------------------------------------------------
        */

                    if (
                        $hasER &&
                        $record->location_name == 'Field Work'
                    ) {
                        $record->hide = true;
                    }

                    if (
                        $hasField &&
                        in_array($record->location_name, [
                            'ER Nasional',
                            'ER Internasional'
                        ])
                    ) {
                        $record->hide = true;
                    }

                    /*
        |--------------------------------------------------------------------------
        | Jika sudah ada H/M pada lokasi lain,
        | maka sembunyikan status selain hadir.
        |--------------------------------------------------------------------------
        */

                    if (
                        $hasPresent &&
                        !in_array($record->status, [
                            'checkin',
                            'checkout'
                        ])
                    ) {
                        $record->hide = true;
                    }
                }
            }

            $attendances = $attendances->groupBy('user_id');

            return view(
                'admin.attendanceReport',
                compact(
                    'type',
                    'employees',
                    'attendances',
                    'dates',
                    'startDate',
                    'endDate',
                    'leaveMap',

                )
            );
        }

        /*
    |--------------------------------------------------------------------------
    | DATA
    |--------------------------------------------------------------------------
    */

        $attendances = $query
            ->orderBy('attendances.date', 'desc')
            ->paginate(20)
            ->appends($request->query());

        /*
    |--------------------------------------------------------------------------
    | SUMMARY
    |--------------------------------------------------------------------------
    */

        return view(
            'admin.attendanceReport',
            compact(
                'attendances',
                'type'
            )
        );
    }

    public function exportPdf(Request $request, $userId)
    {
        $monthInput = $request->month ?? now()->format('Y-m');

        [$year, $month] = explode('-', $monthInput);

        // Periode Payroll 26 - 25
        $startDate = Carbon::create($year, $month, 1)
            ->subMonth()
            ->day(26);

        $endDate = Carbon::create($year, $month, 25);

        // Daftar tanggal
        $dates = [];

        for (
            $date = $startDate->copy();
            $date->lte($endDate);
            $date->addDay()
        ) {
            $dates[] = $date->format('Y-m-d');
        }


        // Data Karyawan
        $employee = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->join('divisions', 'employees.division_id', '=', 'divisions.id')
            ->where('employees.user_id', $userId)
            ->select(
                'employees.*',
                'users.name',
                'divisions.division_name'
            )
            ->first();

        if (!$employee) {
            abort(404);
        }

        // Data Absensi
        $employeeAttendance = DB::table('attendances')
            ->leftJoin(
                'worktype',
                'attendances.id_work_type',
                '=',
                'worktype.id'
            )
            ->where('attendances.user_id', $userId)
            ->whereBetween('attendances.date', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d')
            ])
            ->select(
                'attendances.*',
                'worktype.work_type as worktype_name'
            )
            ->orderBy('attendances.date')
            ->get();

        $approvedLeaves = DB::table('leave_requests')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->where('leave_requests.employee_code', $employee->employee_code)
            ->where('leave_requests.status', 'Approved')
            ->whereDate('leave_requests.start_date', '<=', $endDate)
            ->whereDate('leave_requests.end_date', '>=', $startDate)
            ->select(
                'leave_requests.start_date',
                'leave_requests.end_date',
                'leave_types.leave_type'
            )
            ->get();

        $leaveMap = [];

        foreach ($approvedLeaves as $leave) {

            $period = CarbonPeriod::create(
                $leave->start_date,
                $leave->end_date
            );

            foreach ($period as $date) {

                $leaveMap[$date->format('Y-m-d')] = [
                    'type' => $leave->leave_type
                ];
            }
        }

        foreach ($employeeAttendance as $attendance) {

            $attendance->location_name = '-';

            // koordinat sesuai status
            if ($attendance->status == 'checkin') {

                $lat = $attendance->latitude;
                $lng = $attendance->longitude;
            } elseif ($attendance->status == 'checkout') {

                $lat = $attendance->checkout_latitude;
                $lng = $attendance->checkout_longitude;
            } else {

                $lat = $attendance->checkout_latitude;
                $lng = $attendance->checkout_longitude;
            }

            // Field Work
            if ($attendance->worktype_name == 'Field Work') {

                $attendance->location_name = 'Field Work';
            }

            // Emergency Response
            elseif ($attendance->worktype_name == 'Emergency Response') {

                if ($lat && $lng) {

                    $isIndonesia =
                        $lat >= -11 &&
                        $lat <= 6 &&
                        $lng >= 95 &&
                        $lng <= 141;

                    $attendance->location_name =
                        $isIndonesia
                        ? 'ER Nasional'
                        : 'ER Internasional';
                }
            }

            // Regular Office
            else {

                if ($lat && $lng) {

                    // Citra Indah City - Jonggol
                    if (
                        $lat >= -6.50 && $lat <= -6.38 &&
                        $lng >= 107.00 && $lng <= 107.07
                    ) {

                        $attendance->location_name = 'Bogor';
                    }

                    // Kartosuro - Sukoharjo
                    elseif (
                        $lat >= -7.5750 && $lat <= -7.5300 &&
                        $lng >= 110.7100 && $lng <= 110.7700
                    ) {

                        $attendance->location_name = 'Sukoharjo';
                    } else {

                        $attendance->location_name = 'Luar Area';
                    }
                }
            }
        }

        // ======================================================
        // Jika pada tanggal yang sama ada ER atau Field Work,
        // maka hanya tampil pada lokasi tersebut.
        // ======================================================

        $attendanceByUserDate = $employeeAttendance->groupBy(function ($item) {
            return $item->user_id . '_' . $item->date;
        });

        foreach ($attendanceByUserDate as $records) {

            $hasER = $records->contains(function ($r) {
                return in_array($r->location_name, [
                    'ER Nasional',
                    'ER Internasional'
                ]);
            });

            $hasField = $records->contains(function ($r) {
                return $r->location_name == 'Field Work';
            });

            foreach ($records as $record) {

                if ($hasER && $record->location_name == 'Field Work') {
                    $record->hide = true;
                }

                if (
                    $hasField &&
                    in_array($record->location_name, [
                        'ER Nasional',
                        'ER Internasional'
                    ])
                ) {
                    $record->hide = true;
                }
            }
        }

        // Lokasi unik
        $locations = $employeeAttendance
            ->pluck('location_name')
            ->filter()
            ->unique()
            ->values();

        $rows = [];

        foreach ($locations as $location) {

            $present = 0;
            $sick = 0;
            $leaveCount = 0;
            $alpha = 0;

            $days = [];

            foreach ($dates as $date) {

                $attendance = $employeeAttendance
                    ->where('date', $date)
                    ->where('location_name', $location)
                    ->first();

                // jika record disembunyikan jangan dianggap absensi
                if ($attendance && ($attendance->hide ?? false)) {
                    $attendance = null;
                }
                // Apakah pada tanggal tersebut ada absensi di lokasi lain?
                $attendanceAnyLocation = $employeeAttendance
                    ->where('date', $date)
                    ->filter(function ($item) {
                        return !($item->hide ?? false);
                    })
                    ->first();

                $hasPresent = $employeeAttendance
                    ->where('date', $date)
                    ->filter(function ($item) {
                        return !($item->hide ?? false)
                            && $item->status == 'checkout';
                    })
                    ->isNotEmpty();

                $leave = $leaveMap[$date] ?? null;

                $value = '';
                $status = '';

                if ($attendance) {

                    $status = $attendance->status;

                    switch ($attendance->status) {

                        case 'checkout':
                            $value = 'P';
                            $present++;
                            break;

                        case 'checkin':
                            $value = 'M';
                            break;

                        case 'sakit':
                            $value = 'S';
                            $sick++;
                            break;

                        case 'leave':
                            $value = 'L';
                            $leaveCount++;
                            break;
                    }
                } elseif ($leave) {

                    // Sudah hadir di lokasi lain → jangan tampilkan izin
                    if ($hasPresent) {

                        $value = '';
                        $status = '';
                    } else {

                        if ($leave['type'] == 'Cuti Sakit') {

                            $value = 'S';
                            $status = 'sakit';
                            $sick++;
                        } else {

                            $value = 'I';
                            $status = 'izin';
                            $leaveCount++;
                        }
                    }
                } else {

                    $carbon = Carbon::parse($date);

                    // Ada absensi di lokasi lain
                    if ($attendanceAnyLocation) {

                        $value = '';
                        $status = '';
                    }

                    // Masa depan
                    elseif ($carbon->isFuture()) {

                        $value = '-';
                        $status = '';
                    }

                    // Hari libur
                    elseif (isHolidayAttendance($carbon)) {

                        $value = '-';
                        $status = '';
                    }

                    // Alpha
                    else {

                        $value = 'A';
                        $status = 'alpha';
                        $alpha++;
                    }
                }

                $days[$date] = [
                    'symbol' => $value,
                    'status' => $status,
                ];
            }

            $rows[] = [
                'location'   => $location,
                'department' => $employee->division_name,
                'days'       => $days,
                'present'    => $present,
                'sick'       => $sick,
                'leave'      => $leaveCount,
                'alpha'      => $alpha,
            ];
        }


        // Generate PDF
        $pdf = Pdf::loadView(
            'admin.pdf.attendancePdfReport',
            compact(
                'employee',
                'rows',
                'dates',
                'startDate',
                'endDate',
                'employeeAttendance'
            )
        );

        $pdf->setPaper('legal', 'landscape');

        return $pdf->download(
            'Attendance_' .
                $employee->name . '_' .
                $startDate->format('dmY') . '_' .
                $endDate->format('dmY') .
                '.pdf'
        );
    }
}
