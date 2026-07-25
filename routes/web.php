<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HrdController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;



// Route untuk trigger Login Google
Route::get('auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);



// =======================
// USER INACTIVE
// =======================

Route::middleware(['auth'])->group(function () {

    Route::get('/waiting_verification', [EmployeeController::class, 'waiting_verification'])
        ->middleware('auth')
        ->name('waiting.verification');

    Route::get('/employee', [EmployeeController::class, 'create'])
        ->name('employee');

    Route::post('/employee/store', [EmployeeController::class, 'store'])
        ->name('employee.store');

    Route::get('/attendance/check-in', [AttendanceController::class, 'checkIn'])
        ->name('attendance.checkin');

    Route::get('/attendance/check-out', [AttendanceController::class, 'checkOut'])
        ->name('attendance.checkout');

    Route::get('/attendance/leave_request', [AttendanceController::class, 'leave_request'])
        ->name('attendance.leave_request');

    Route::post('/attendance/check-in/process', [AttendanceController::class, 'store'])
        ->name('attendance.store');

    Route::put('/attendance/check-out/process', [AttendanceController::class, 'checkOutStore'])
        ->name('attendance.checkout.store');

    Route::post('/attendance/leave_request/process', [LeaveRequestController::class, 'store'])
        ->name('attendance.leave-request.store');

    Route::get('/dashboard_absensi/leave_request/data', [LeaveRequestController::class, 'leavesReqData'])
        ->name('attendance.leave_request.data');

    Route::get('/leave-request/{id}/approved', [LeaveRequestController::class, 'ApprovedStatusLeaveRequest'])
        ->name('leave_request.approved');

    Route::get('/leave-request/{id}/rejected', [LeaveRequestController::class, 'RejectedStatusLeaveRequest'])
        ->name('leave_request.rejected');

    Route::get('/leave-request/{id}/show', [LeaveRequestController::class, 'ManagerShowReq'])
        ->name('leave_request.show');

    Route::get('/leave-request/{id}/print', [LeaveRequestController::class, 'print'])
        ->name('leave_request.print');
});


// =======================
// USER ACTIVE
// =======================

Route::middleware(['auth', 'user.active'])->group(function () {

    Route::get('/dashboard_absensi', [AttendanceController::class, 'dashboard_absensi'])
        ->name('dashboard_absensi');
});


// =======================
// ADMIN ACTIVE
// =======================

Route::middleware(['auth', 'user.active', 'admin'])->group(function () {

    Route::name('hrd.')->group(function () {

        Route::get('/hrd/dashboard', [HrdController::class, 'dashboardHRD'])
            ->name('dashboard');
        Route::get('/hrd/employees', [EmployeeController::class, 'employees'])
            ->name('employees');
        Route::get('hrd/attendance/report', [AttendanceController::class, 'AttendanceReport'])
            ->name('attendance.report');
        Route::get(
            '/hrd/attendance/export/pdf/{employee}',
            [AttendanceController::class, 'exportPdf']
        )->name('attendance.export.pdf');
        Route::post(
            'hrd/employees/{id}/change-status',
            [EmployeeController::class, 'changeStatus']
        )->name('employees.changeStatus');

        Route::get('hrd/leave_request', [LeaveRequestController::class, 'leaveRequest'])
            ->name('leave_request');
        Route::get('hrd/leave_request/data', [LeaveRequestController::class, 'data'])
            ->name('leave_request.data');
        Route::get('hrd/leave_request/{id}/show', [LeaveRequestController::class, 'show'])
            ->name('leave_request.show');

        Route::get('hrd/leave-request/{id}/approved', [LeaveRequestController::class, 'ApprovedStatusLeaveRequest'])
            ->name('leave_request.approved');

        Route::get('hrd/leave-request/{id}/rejected', [LeaveRequestController::class, 'RejectedStatusLeaveRequest'])
            ->name('leave_request.rejected');

        Route::get('hrd/leave-request/{id}/print', [LeaveRequestController::class, 'print'])
            ->name('leave_request.print');
    });
    Route::get('/employees/data', [EmployeeController::class, 'employeesData'])
        ->name('employees.data');

    Route::get('/employees/{employee}/detail', [EmployeeController::class, 'detail'])
        ->name('employees.detail');

    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])
        ->name('hrd.employee.edit');

    Route::put('/employees/{employee}/update', [EmployeeController::class, 'update'])
        ->name('employees.update');

    Route::delete('/employees/{employee}/delete', [EmployeeController::class, 'destroy'])
        ->name('hrd.employees.destroy');
});


Route::get('/', function () {
    return view('welcome');
});



Route::get('/login', [AuthController::class, 'login'])->name('login');

Route::post('/login', [AuthController::class, 'loginProcess'])->name('loginProcess');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerProcess'])->name('registerProcess');
