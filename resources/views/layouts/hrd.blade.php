<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard HRD')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('styles')
</head>

<body class="bg-slate-100">

       {{-- SIDEBAR FIXED --}}
        <aside class="hidden lg:flex flex-col w-72 h-screen fixed left-0 top-0 bg-white border-r z-40">
        
            <div class="h-20 flex items-center px-6 border-b flex-shrink-0">
                <div class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-white">
                    <i class="fa-solid fa-users"></i>
                </div>
        
                <h1 class="ml-3 text-2xl font-bold">
                    HRALKHAIR
                </h1>
            </div>
        
            {{-- nav dengan overflow-y-auto agar menu bisa di-scroll jika layar pendek --}}
            <nav class="flex-1 p-4 overflow-y-auto space-y-1">
        
                <a href="{{ route('hrd.dashboard') }}"
                    class="flex items-center gap-3 p-3 rounded-xl transition
                    {{ request()->is('hrd/dashboard') ? 'bg-slate-900 text-white' : 'hover:bg-slate-100' }}">
                    <i class="fa-solid fa-chart-line"></i>
                    Dashboard
                </a>
        
                <a href="{{ route('hrd.employees') }}"
                    class="relative flex items-center gap-3 p-3 rounded-xl transition
                    {{ request()->is('hrd/employees*') ? 'bg-slate-900 text-white' : 'hover:bg-slate-100' }}">
        
                    <i class="fa-solid fa-users"></i>
                    <span>Employee</span>
        
                    @if($pendingEmployees > 0)
                    <span
                        class="absolute top-2 right-2 w-3 h-3 rounded-full bg-red-500 border-2 border-white">
                    </span>
                    @endif
                </a>
        
                <a href="{{ route('hrd.attendance.report') }}"
                    class="flex items-center gap-3 p-3 rounded-xl transition
                    {{ request()->is('hrd/attendance*') ? 'bg-slate-900 text-white' : 'hover:bg-slate-100' }}">
                    <i class="fa-solid fa-calendar-check"></i>
                    Attendance
                </a>
        
                <a href="{{ route('hrd.leave_request') }}"
                    class="relative flex items-center gap-3 p-3 rounded-xl transition
                    {{ request()->is('hrd/leave_request*') ? 'bg-slate-900 text-white' : 'hover:bg-slate-100' }}">
        
                    <i class="fa-solid fa-file-signature"></i>
                    <span>Leave Request</span>
        
                    @if($pendingLeaveRequests > 0)
                    <span
                        class="absolute top-2 right-2 w-3 h-3 rounded-full bg-red-500 border-2 border-white">
                    </span>
                    @endif
                </a>
        
                <!-- <a href="#"
                    class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-100 transition">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    Payroll
                </a> -->
        
            </nav>
        
        </aside>
        
        {{-- KONTEN UTAMA (Tambahkan ml-72 di layar lg agar tidak terhalang sidebar) --}}
        <main class="lg:ml-72 min-h-screen">
            {{-- HEADER --}}
                    <header class="bg-white border-b px-4 md:px-8 py-5">
        
                        <div class="flex flex-col md:flex-row justify-between gap-4">
        
                            <div>
                                <h2 class="text-3xl font-bold text-slate-800">
                                    @yield('page-title')
                                </h2>
        
                                <p class="text-slate-500 mt-1">
                                    @yield('page-description')
                                </p>
                            </div>
        
                            <div class="relative">
        
                                <button
                                    type="button"
                                    id="notificationBtn"
                                    class="relative w-12 h-12 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition flex items-center justify-center">
                            
                                    <!-- 🟢 Ikon diganti ke Garis Tiga (Hamburger Menu) -->
                                    <i class="fa-solid fa-bars text-lg text-gray-700"></i>
                            
                                    @if($totalNotifications > 0)
                                    <span
                                        class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full bg-red-500 text-white text-[11px] font-semibold flex items-center justify-center">
                                        {{ $totalNotifications }}
                                    </span>
                                    @endif
                            
                                </button>
                            
                                {{-- Dropdown --}}
                                <div
                                    id="notificationDropdown"
                                    class="hidden absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden z-50">
                            
                                    <div class="px-5 py-4 border-b bg-gray-50">
                                        <h3 class="font-semibold text-gray-800">
                                            Menu & Notifications
                                        </h3>
                                    </div>
                            
                                    <div class="max-h-80 overflow-y-auto divide-y divide-gray-100">
                            
                                        @if($pendingEmployees > 0)
                                        <a
                                            href="{{ route('hrd.employees') }}"
                                            class="flex items-start gap-3 px-5 py-4 hover:bg-gray-50 transition">
                            
                                            <div class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-user-clock"></i>
                                            </div>
                            
                                            <div class="flex-1">
                                                <p class="font-medium text-gray-800">
                                                    Employee Verification
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    {{ $pendingEmployees }} employee(s) waiting for verification.
                                                </p>
                                            </div>
                                        </a>
                                        @endif
                            
                                        @if($pendingLeaveRequests > 0)
                                        <a
                                            href="{{ route('hrd.leave_request') }}"
                                            class="flex items-start gap-3 px-5 py-4 hover:bg-gray-50 transition">
                            
                                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-calendar-check"></i>
                                            </div>
                            
                                            <div class="flex-1">
                                                <p class="font-medium text-gray-800">
                                                    Leave Request
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    {{ $pendingLeaveRequests }} leave request(s) waiting approval.
                                                </p>
                                            </div>
                                        </a>
                                        @endif
                            
                                        {{-- Link ke Dashboard Absensi --}}
                                        <a
                                            href="{{ route('dashboard_absensi') }}"
                                            class="flex items-start gap-3 px-5 py-4 hover:bg-gray-50 transition">
                            
                                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-clipboard-user"></i>
                                            </div>
                            
                                            <div class="flex-1">
                                                <p class="font-medium text-gray-800">
                                                    Dashboard Absensi
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    Lihat rekap & riwayat kehadiran.
                                                </p>
                                            </div>
                                        </a>
                            
                                        @if($pendingEmployees == 0 && $pendingLeaveRequests == 0)
                                        <div class="p-8 text-center text-gray-400">
                                            <i class="fa-regular fa-bell-slash text-4xl mb-3"></i>
                                            <p class="font-medium">
                                                No pending notifications
                                            </p>
                                        </div>
                                        @endif
                            
                                    </div>
                            
                                </div>
                            
                            </div>
        
                        </div>
        
                    </header>
        
                    <div class="p-4 md:p-8">
                        @yield('content')
                    </div>
        </main>

    @stack('scripts')

</body>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const btn = document.getElementById('notificationBtn');
        const dropdown = document.getElementById('notificationDropdown');

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target) && !btn.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

    });

    $('#employeesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('employees.data') }}",

        columns: [{
                data: 'employee',
                name: 'users.name'
            },
            {
                data: 'employee_code',
                name: 'employee_code'
            },
            {
                data: 'division_name',
                name: 'divisions.division_name'
            },
            {
                data: 'join_date',
                name: 'employees.join_date'
            },
            {
                data: 'status_badge',
                name: 'users.status'
            },
            {
                data: 'action',
                orderable: false,
                searchable: false
            }
        ]
    });

    $(document).on('click', '.viewEmployee', function() {

        let id = $(this).data('id');

        $.ajax({
            url: '/employees/' + id + '/detail',
            type: 'GET',

            success: function(response) {

                $('#employee_name').text(response.name);
                $('#employee_email').text(response.email);
                $('#employee_code').text(response.employee_code);
                $('#employee_division').text(response.division);
                $('#employee_phone').text(response.phone);
                $('#employee_status').text(response.status);

                let btn = $('#changeStatusBtn');

                btn.removeClass('hidden bg-green-600 bg-red-600');

                // gunakan response.user_id jika yang dikirim adalah user_id
                btn.attr('data-id', response.user_id);

                if (response.status === 'waiting') {

                    btn
                        .text('Change Status to Active')
                        .removeClass('bg-red-600')
                        .addClass('bg-green-600')
                        .attr('data-status', 'active');

                } else if (response.status === 'active') {

                    btn
                        .text('Change Status to Inactive')
                        .removeClass('bg-green-600')
                        .addClass('bg-red-600')
                        .attr('data-status', 'inactive');

                } else {

                    btn
                        .text('Change Status to Active')
                        .removeClass('bg-red-600')
                        .addClass('bg-green-600')
                        .attr('data-status', 'active');
                }

                $('#employeeModal')
                    .removeClass('hidden')
                    .addClass('flex');
            }
        });

    });

    $(document).on('click', '#changeStatusBtn', function() {

        let id = $(this).data('id');
        let status = $(this).data('status');

        $.ajax({
            url: '/hrd/employees/' + id + '/change-status',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                status: status
            },

            success: function(res) {

                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: res.message,
                    timer: 1800,
                    showConfirmButton: false
                });

                $('#employeeModal')
                    .removeClass('flex')
                    .addClass('hidden');

                $('#employeesTable').DataTable().ajax.reload(null, false);
            },

            error: function(xhr) {

                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text: xhr.responseJSON?.message ?? 'Failed to update employee status.'
                });

            }

        });

    });

    $('#closeModal').click(function() {
        $('#employeeModal')
            .removeClass('flex')
            .addClass('hidden');
    });

    $('#employeeModal').click(function(e) {

        if (e.target === this) {
            $(this)
                .removeClass('flex')
                .addClass('hidden');
        }

    });


    // DELETE

    $(document).on('click', '.deleteBtn', function() {

        let id = $(this).data('id');

        Swal.fire({
            title: 'Hapus Employee?',
            text: "Data akan dipindahkan ke Trash.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: '/employees/' + id + '/delete',
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },

                    success: function(response) {

                        $('#employeesTable')
                            .DataTable()
                            .ajax
                            .reload(null, false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                    },

                    error: function() {
                        console.log(xhr.responseText);

                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseText
                        });

                    }
                });

            }

        });

    });

    $(document).on('click', '.btn-approve', function(e) {

        e.preventDefault();

        let url = $(this).attr('href');

        Swal.fire({
            title: 'Approve Request?',
            text: 'Leave request akan disetujui.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Approve',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {
                window.location.href = url;
            }

        });

    });

    $(document).on('click', '.btn-reject', function(e) {

        e.preventDefault();

        let url = $(this).attr('href');

        Swal.fire({
            title: 'Reject Request?',
            text: 'Leave request akan ditolak.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Reject',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {
                window.location.href = url;
            }

        });

    });
</script>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: "{{ session('success') }}",
        timer: 2500,
        showConfirmButton: false
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: "{{ session('error') }}"
    });
</script>
@endif
<style>
    table.dataTable {
        border-collapse: collapse !important;
        width: 100% !important;
    }

    table.dataTable thead th {
        background: #f8fafc;
        color: #374151;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        border-bottom: 2px solid #e5e7eb;
        padding: 14px 12px !important;
    }

    table.dataTable tbody td {
        padding: 14px 12px !important;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    table.dataTable tbody tr:hover {
        background-color: #f8fafc;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 6px 12px;
        background: white;
        margin-left: 6px;
    }

    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 15px;
    }

    .dataTables_wrapper .dataTables_info {
        color: #6b7280;
        font-size: 14px;
        margin-top: 15px;
    }

    .dataTables_wrapper .dataTables_paginate {
        margin-top: 15px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 8px !important;
        border: 1px solid #e5e7eb !important;
        margin: 0 2px !important;
        background: white !important;
        color: #374151 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #2563eb !important;
        color: white !important;
        border-color: #2563eb !important;
    }

    .dataTables_processing {
        border-radius: 12px !important;
        border: none !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
    }
</style>

</html>