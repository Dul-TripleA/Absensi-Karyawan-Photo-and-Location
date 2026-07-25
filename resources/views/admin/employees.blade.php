@extends('layouts.hrd')

@section('title', 'Al Khair Employees')

@section('page-title', 'Employees Data')

@section('page-description', 'Data karyawan Al Khair')

@section('content')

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