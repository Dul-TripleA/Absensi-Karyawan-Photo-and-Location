<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.hrd', function ($view) {

            // Employee menunggu verifikasi
            $pendingEmployees = DB::table('users')
                ->where('role', '!=', 'admin')
                ->where('status', 'waiting')
                ->count();

            // Default jika belum login
            $pendingLeaveRequests = 0;

            if (Auth::check()) {

                $pendingLeaveRequests = DB::table('leave_approvals')
                    ->where('approver_id', Auth::id())   // id approver yang sedang login
                    ->where('status', 'Pending')
                    ->count();
            }

            $totalNotifications = $pendingEmployees + $pendingLeaveRequests;

            $view->with(compact(
                'pendingEmployees',
                'pendingLeaveRequests',
                'totalNotifications'
            ));
        });
    }
}