<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Dashboard Absensi</title>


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
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto px-4 py-8">

        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Dashboard Absensi
                    </h1>
                    
                    <p class="text-gray-500 text-sm">
                        Selamat datang, {{ Auth::user()->name }} - {{ $user->division_name }}
                    </p>
                </div>

                <div class="bg-blue-50 border border-blue-100 px-5 py-3 rounded-xl text-center">
                    <div id="live-clock" class="text-2xl font-bold text-blue-700">
                        00:00:00
                    </div>
                    <div id="live-date" class="text-xs text-blue-500 mt-1">
                        -
                    </div>
                
                    {{-- Cek role user --}}
                    @if(in_array(auth()->user()->role, ['admin', 'superadmin']))
                        <a href="{{ route('hrd.dashboard') }}" class="inline-block mt-3 px-4 py-1.5 text-xs font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                            Ke Halaman Admin
                        </a>
                    @endif
                </div>

            </div>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
        @endif

        {{-- Alert Error --}}
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-3" role="alert">
                <strong class="font-bold">Gagal! </strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Menu Absensi --}}
            <div class="lg:col-span-2">

                <div class="bg-white rounded-2xl shadow-sm p-6">

                    <h2 class="text-lg font-semibold text-gray-800 mb-5">
                        Absensi Kehadiran
                    </h2>

                    @php

                    $now = \Carbon\Carbon::now('Asia/Jakarta');

                    $checkInStart = \Carbon\Carbon::today('Asia/Jakarta')->setTime(8,30);
                    $checkInEnd = \Carbon\Carbon::today('Asia/Jakarta')->setTime(23,30);

                    $checkOutStart = \Carbon\Carbon::today('Asia/Jakarta')->setTime(16,30);
                    $checkOutEnd = \Carbon\Carbon::today('Asia/Jakarta')->setTime(23,30);

                    $isCheckInTime = $now->between($checkInStart, $checkInEnd);

                    $isCheckOutTime = $now->between($checkOutStart, $checkOutEnd);

                    $hasCheckIn = $todayAttendance && $todayAttendance->check_in_time;
                    $hasCheckOut = $todayAttendance && $todayAttendance->check_out_time;

                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        {{-- CHECK IN --}}
                        @if(!$isCheckInTime)

                        <button disabled
                            class="bg-gray-100 border border-gray-200 rounded-xl p-5 cursor-not-allowed opacity-70">

                            <div class="text-4xl mb-2">⛔</div>

                            <div class="font-semibold text-gray-500">
                                Clock In Ditutup
                            </div>

                            <div class="text-xs text-gray-400 mt-2">
                                08:30 - 23:30 WIB
                            </div>

                        </button>

                        @elseif($hasCheckIn)

                        <button disabled
                            class="bg-gray-100 border border-gray-200 rounded-xl p-5 cursor-not-allowed opacity-70">

                            <div class="text-4xl mb-2">✅</div>

                            <div class="font-semibold text-gray-500">
                                Sudah Clock In
                            </div>

                        </button>

                        @else

                        <a href="{{ route('attendance.checkin') }}"
                            class="bg-blue-50 border border-blue-200 rounded-xl p-5 hover:bg-blue-100 transition text-center">

                            <div class="text-4xl mb-2">💼</div>

                            <div class="font-semibold text-blue-700">
                                Clock In
                            </div>

                        </a>

                        @endif


                        {{-- CHECK OUT --}}
                        @if(!$isCheckOutTime)

                        <button disabled
                            class="bg-gray-100 border border-gray-200 rounded-xl p-5 cursor-not-allowed opacity-70">

                            <div class="text-4xl mb-2">⛔</div>

                            <div class="font-semibold text-gray-500 text-sm">
                                Clock Out Belum Dibuka
                            </div>

                            <div class="text-xs text-gray-400 mt-2">
                                Mulai pukul 16:30 WIB
                            </div>

                        </button>

                        @elseif(!$hasCheckIn)

                        <button disabled
                            class="bg-gray-100 border border-gray-200 rounded-xl p-5 cursor-not-allowed opacity-70">

                            <div class="text-4xl mb-2">🚫</div>

                            <div class="font-semibold text-gray-500">
                                Clock In Dulu
                            </div>

                        </button>

                        @elseif($hasCheckOut)

                        <button disabled
                            class="bg-gray-100 border border-gray-200 rounded-xl p-5 cursor-not-allowed opacity-70">

                            <div class="text-4xl mb-2">✅</div>

                            <div class="font-semibold text-gray-500">
                                Sudah Clock Out
                            </div>

                        </button>

                        @else

                        <a href="{{ route('attendance.checkout') }}"
                            class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 hover:bg-yellow-100 transition text-center">

                            <div class="text-4xl mb-2">🚪</div>

                            <div class="font-semibold text-yellow-700">
                                Clock Out
                            </div>

                        </a>

                        @endif
                        {{-- IZIN --}}
                        <a href="{{ route('attendance.leave_request') }}"
                            class="bg-green-50 border border-green-200 rounded-xl p-5 hover:bg-green-100 transition text-center">

                            <div class="text-4xl mb-2">✉️</div>

                            <div class="font-semibold text-green-700">
                                Leave Request
                            </div>

                        </a>

                    </div>

                </div>

            </div>

            {{-- Status Hari Ini --}}
            <div>

                <div class="bg-white rounded-2xl shadow-sm p-6">

                    <h2 class="text-lg font-semibold text-gray-800 mb-4">
                        Status Hari Ini
                    </h2>

                    @if($todayAttendance)

                    <div class="space-y-3">

                        <div class="bg-green-50 border border-green-200 rounded-xl p-3">
                            <div class="text-sm text-gray-500">
                                Clock In
                            </div>

                            <div class="font-bold text-green-700 text-lg">
                                {{ $todayAttendance->check_in_time }}
                            </div>
                        </div>

                        @if(isset($todayAttendance->check_out_time) && $todayAttendance->check_out_time)

                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3">
                            <div class="text-sm text-gray-500">
                                Clock Out
                            </div>

                            <div class="font-bold text-blue-700 text-lg">
                                {{ \Carbon\Carbon::parse($todayAttendance->check_out_time)->format('H:i') }} WIB
                            </div>
                        </div>

                        @endif

                        <div class="bg-gray-50 border rounded-xl p-3">
                            <div class="text-sm text-gray-500 mb-1">
                                Lokasi
                            </div>

                            <div class="font-medium text-gray-700">
                                {{ $todayAttendance->city_name ?? '-' }}
                            </div>
                        </div>

                        @if(isset($todayAttendance->status))

                        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-3">
                            <div class="text-sm text-gray-500">
                                Status
                            </div>

                            <div class="font-semibold text-indigo-700">
                                {{ ucfirst($todayAttendance->status) }}
                            </div>
                        </div>

                        @endif

                    </div>

                    @else

                    <div class="bg-gray-50 border border-dashed rounded-xl p-6 text-center">

                        <div class="text-4xl mb-2">
                            ⏰
                        </div>

                        <div class="text-gray-500 text-md">
                            Anda belum melakukan absensi hari ini.
                        </div>

                    </div>

                    @endif

                </div>

            </div>

        </div>

        @if($user->division_name === 'Head Office')
        <div class="lg:col-span-2 mt-5">

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">
                    Leave Request to Head Office
                </h2>
                <div class="mb-5">
                    <select id="status" class="border rounded-lg px-4 py-2">
                        <option value="">Semua Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>

                <table id="approvalTable" class="w-full table-auto text-xs">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Employee</th>
                            <th>Employee Code</th>
                            <th>Leave Type</th>
                            <th>Date</th>
                            <th>Total Days</th>
                            <th>Status</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        @endif
    </div>


    <script>
        $(function() {
            let table = $('#approvalTable').DataTable({

                processing: true,
                serverSide: true,

                ajax: {
                    url: "{{ route('attendance.leave_request.data') }}",
                    data: function(d) {
                        d.status = $('#status').val();
                    }
                },

                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'employee_name',
                        name: 'users.name'
                    },
                    {
                        data: 'employee_code',
                        name: 'employees.employee_code'
                    },
                    {
                        data: 'leave_type',
                        name: 'leave_types.leave_type'
                    },
                    {
                        data: 'date',
                        name: 'date',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'total_days',
                        name: 'leave_requests.total_days',
                        className: 'text-center'
                    },
                    {
                        data: 'status',
                        name: 'leave_approvals.status',
                        className: 'text-center'
                    },
                    {
                        data: 'action',
                        searchable: false,
                        orderable: false
                    }
                ]

            });

            $('#status').on('change', function() {
                table.ajax.reload();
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

        function updateClock() {
            const now = new Date();

            document.getElementById('live-clock').innerHTML =
                now.toLocaleTimeString('id-ID');

            document.getElementById('live-date').innerHTML =
                now.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
        }

        updateClock();
        setInterval(updateClock, 1000);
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
            text: "{{ session('error') }"
        });
    </script>
    @endif

</body>

</html>