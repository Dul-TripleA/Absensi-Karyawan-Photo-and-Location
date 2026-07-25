@extends('layouts.hrd')

@section('title', 'Dashboard HRD')

@section('page-title', 'Dashboard')

@section('page-description', 'Selamat datang di dashboard HRD AL Khair')

@section('content')

{{-- Card Statistic --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

    <div class="bg-white rounded-2xl p-6 shadow-sm">

        <div class="flex justify-between">

            <div>
                <p class="text-slate-500">
                    Total Employee
                </p>

                <h3 class="text-4xl font-bold mt-2">
                    {{ $employees_count['active']}}
                </h3>

            </div>

            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-users text-blue-600"></i>
            </div>
        </div>

        <p class="text-blue-600 mt-3">
            {{ $employees_count['waiting']}} Staff waiting verification
        </p>

    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm">

        <div class="flex justify-between">

            <div>
                <p class="text-slate-500">
                    Clock in Present
                </p>

                <h3 class="text-4xl font-bold mt-2">
                    {{ $clock_in_count }}
                </h3>


            </div>

            <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-user-check text-green-600"></i>
            </div>

        </div>
        <p class="text-green-600 mt-3">
            {{ $notClockInCount }} Staff belum melakukan clock in
        </p>

    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm">

        <div class="flex justify-between">

            <div>
                <p class="text-slate-500">
                    Clock out Present

                <h3 class="text-4xl font-bold mt-2">
                    {{ $clock_out_count }}
                </h3>


            </div>

            <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-user-plus text-red-600"></i>
            </div>

        </div>
        <p class="text-red-600 mt-3">
            {{ $notClockOutCount }} Staff belum melakukan clock out
        </p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm">

        <div class="flex justify-between">

            <div>
                <p class="text-slate-500">
                    Leave Request
                </p>

                <h3 class="text-4xl font-bold mt-2">
                    {{ $leave_request_count }}
                </h3>

                <p class="text-yellow-600 mt-2">
                    Pending
                </p>
            </div>

            <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-file-signature text-yellow-600"></i>
            </div>

        </div>

    </div>

</div>

<div class="bg-white mt-2 rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

    <div class="p-4">
        <table id="employeesTable" class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th>Employee</th>
                    <th>Employee ID</th>
                    <th>Division</th>
                    <th>Join Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>

</div>

<!-- Modal -->
<div id="employeeModal"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl w-full max-w-2xl p-6">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">
                Detail Karyawan
            </h2>

            <div class="mt-6 flex justify-end gap-2">

                <button id="changeStatusBtn"
                    class="hidden px-4 py-2 rounded-lg text-white font-medium">
                </button>

                <button id="closeModal"
                    class="px-4 py-2 rounded-lg bg-gray-500 text-white">
                    Close
                </button>


            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="text-gray-500 text-sm">Nama</label>
                <p id="employee_name" class="font-semibold"></p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">Email</label>
                <p id="employee_email" class="font-semibold"></p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">Employee Code</label>
                <p id="employee_code" class="font-semibold"></p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">Division</label>
                <p id="employee_division" class="font-semibold"></p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">Phone</label>
                <p id="employee_phone" class="font-semibold"></p>
            </div>

            <div>
                <label class="text-gray-500 text-sm">Status</label>
                <p id="employee_status" class="font-semibold"></p>
            </div>

        </div>

    </div>

</div>

@endsection