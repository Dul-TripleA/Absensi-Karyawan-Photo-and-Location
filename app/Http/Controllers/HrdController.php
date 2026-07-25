<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Employee;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Models\LeaveRequest;
use app\Providers\AppServiceProvider;

class HrdController extends Controller
{
    public function dashboardHRD()
    {
        $active_employees = User::where('status', 'active')->where('role', '!=', 'admin')->count();
        $waiting_employees = User::where('status', 'waiting')->where('role', '!=', 'admin')->count();

        $leave_request_count = LeaveRequest::where('status', 'pending')->count();

        $employees_count = [
            'active' => $active_employees,
            'waiting' => $waiting_employees,
        ];

        $start = Carbon::now('Asia/Jakarta')->startOfDay()->setTime(8, 0, 0);
        $end   = Carbon::now('Asia/Jakarta')->startOfDay()->setTime(23, 0, 0);

        $clock_in_count = DB::table('attendances')
            ->whereIn('status', ['checkin', 'checkout'])
            ->whereDate('date', today())
            ->whereBetween('check_in_time', [$start, $end])
            ->count();

        $clockInUserIds = DB::table('attendances')
            ->whereIn('status', ['checkin', 'checkout'])
            ->whereDate('date', today())
            ->whereBetween('check_in_time', [$start, $end])
            ->pluck('user_id');

        $notClockInCount = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->whereNotIn('user_id', $clockInUserIds)
            ->where('users.role', '!=', 'admin')
            ->where('status', 'active')
            ->count();

        $clock_out_count = DB::table('attendances')
            ->where('status', 'checkout')
            ->whereDate('date', today())
            ->whereBetween('check_out_time', [$start, $end])
            ->count();

        $clockOutUserIds = DB::table('attendances')
            ->where('status', 'checkout')
            ->whereDate('date', today())
            ->whereBetween('check_out_time', [$start, $end])
            ->pluck('user_id');

        $notClockOutCount = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->where('users.role', '!=', 'admin')
            ->whereNotIn('user_id', $clockOutUserIds)
            ->where('status', 'active')
            ->count();

        return view('admin.dashboard', compact(
            'employees_count',
            'clock_in_count',
            'notClockInCount',
            'clock_out_count',
            'notClockOutCount',
            'leave_request_count',
        ));
    }
}
