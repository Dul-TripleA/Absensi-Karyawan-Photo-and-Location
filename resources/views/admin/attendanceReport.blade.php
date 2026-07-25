@extends('layouts.hrd')

@section('title', ' Attendance Report')

@section('page-title', 'Attendance Report')

@section('page-description', 'Laporan Absensi Staff')

@section('content')

<div class="bg-white p-6 rounded-xl shadow max-w-[100%]">

    <h2 class="text-xl font-bold mb-5">
        Laporan Absensi
    </h2>

    <form method="GET">

        <div class="grid grid-cols-5 gap-4 mb-5">

            <select name="type" class="border rounded-lg p-2">
                <option value="daily">Harian</option>
                <option value="weekly">Mingguan</option>
                <option value="monthly">Bulanan</option>
            </select>

            <input
                type="date"
                name="date"
                class="border rounded-lg p-2">

            <input
                type="week"
                name="week"
                class="border rounded-lg p-2">

            <input
                type="month"
                name="month"
                class="border rounded-lg p-2">

            <button
                class="bg-blue-600 text-white rounded-lg">
                Cari
            </button>

        </div>

    </form>

    @if($type == 'weekly')

    <div class="overflow-x-auto">

        <table class="w-full border">

            <thead class="bg-gray-100">

                <tr>
                    <th class="p-3">Employee</th>
                    <th class="p-3">Divisi</th>

                    @foreach($dates as $date)
                    <th class="p-3 text-center">
                        {{ \Carbon\Carbon::parse($date)->format('d/m') }}
                    </th>
                    @endforeach

                    <th class="p-3">M</th>
                    <th class="p-3">H</th>
                    <th class="p-3">I</th>
                    <th class="p-3">S</th>
                    <th class="p-3">A</th>
                    <th class="p-3 text-center">
                        Activity
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($employees as $employee)

                @php

                $in = 0;
                $out = 0;
                $izin = 0;
                $sakit = 0;
                $alpha = 0;

                $employeeAttendance =
                $attendances[$employee->user_id]
                ?? collect();

                @endphp

                <tr class="border-t">

                    <td class="p-3">
                        <p>
                            {{ $employee->name }}
                        </p>
                        <p class="text-xs font-semibold">{{ $employee->employee_code }}</p>
                    </td>

                    <td class="p-3">
                        {{ $employee->division }}
                    </td>


                    @foreach($dates as $date)

                    @php

                    $attendance = $employeeAttendance
                    ->where('date', $date)
                    ->first();

                    $leave = $leaveMap[$employee->employee_code][$date] ?? null;

                    $symbol = '-';
                    $class = '';

                    $attendanceDate = \Carbon\Carbon::parse($date);

                    if ($attendance) {

                    if ($attendance->status == 'checkout') {

                    $symbol = 'H';
                    $class = 'bg-green-200';
                    $out++;

                    } elseif ($attendance->status == 'checkin') {

                    $symbol = 'M';
                    $class = 'bg-yellow-200';
                    $in++;

                    }

                    }
                    // Jika tidak ada absensi tetapi ada cuti yang sudah diapprove
                    elseif ($leave) {

                    if ($leave['type'] == 'Cuti Sakit') {

                    $symbol = 'S';
                    $class = 'bg-gray-200';
                    $sakit++;

                    } else {

                    $symbol = 'I';
                    $class = 'bg-blue-200';
                    $izin++;

                    }

                    }
                    // Tidak ada absensi maupun cuti
                    else {

                    if ($attendanceDate->isFuture()) {

                    $symbol = '-';
                    $class = 'bg-gray-50';

                    } elseif ($attendanceDate->isWeekend()) {

                    $symbol = '-';
                    $class = 'bg-gray-100';

                    } else {

                    $symbol = 'A';
                    $class = 'bg-red-200';
                    $alpha++;

                    }

                    }


                    @endphp

                    <td class="text-center {{ $class }}">
                        {{ $symbol }}
                    </td>

                    @endforeach

                    <td class="text-center">
                        {{ $in }}
                    </td>

                    <td class="text-center">
                        {{ $out }}
                    </td>

                    <td class="text-center">
                        {{ $izin }}
                    </td>

                    <td class="text-center">
                        {{ $sakit }}
                    </td>

                    <td class="text-center">
                        {{ $alpha }}
                    </td>
                    <td class="text-center">

@php
$reports = $employeeAttendance
    ->whereNotNull('daily_report')
    ->sortBy('date')
    ->values();
@endphp

<button
    type="button"
    onclick='openWeeklyReport(@json($reports), "{{ $employee->name }}")'
    class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">

    <i class="fa-solid fa-clipboard-list"></i>

</button>

                    </td>

                    
                    

                </tr>

                @endforeach

            </tbody>

        </table>
        <div id="weeklyReportModal"
                        class="fixed inset-0 hidden items-center justify-center bg-black/50 z-50">

                        <div class="bg-white rounded-xl w-full max-w-4xl shadow-xl">

                            <div class="flex justify-between items-center p-5 border-b">

                                <h3 class="font-bold text-xl">
                                    Weekly Activity Report 
                                    <p id="weeklyEmployeeName" class="text-sm text-gray-500"></p>
                                </h3>

                                <button onclick="closeWeeklyReport()">
                                    ✕
                                </button>

                            </div>

                            <div id="weeklyReportContent"
                                class="max-h-[70vh] overflow-y-auto p-6 space-y-5">
                            </div>

                        </div>

                    </div>
            
        <script>
                        function openWeeklyReport(data, employeeName) {

    document.getElementById("weeklyEmployeeName").innerText = employeeName;

    const body = document.getElementById("weeklyReportContent");

    body.innerHTML = "";

    if (!data || data.length === 0) {

        body.innerHTML = `
            <div class="text-center text-gray-400 py-10">
                Belum ada laporan.
            </div>
        `;

    } else {

        data.forEach(item => {

            const date = new Date(item.date).toLocaleDateString("id-ID", {
                day: "numeric",
                month: "long",
                year: "numeric"
            });

            body.innerHTML += `
                <div class="border rounded-xl p-5">

                    <h4 class="font-bold text-blue-700 mb-4">
                        ${date}
                    </h4>

                    <div class="mb-4">

                        <div class="font-semibold mb-2">
                            To Do
                        </div>

                        <ul class="list-disc list-inside space-y-1">
                            ${createList(item.to_do)}
                        </ul>

                    </div>

                    <div>

                        <div class="font-semibold mb-2">
                            Daily Report
                        </div>

                        <ul class="list-disc list-inside space-y-1">
                            ${createList(item.daily_report)}
                        </ul>

                    </div>

                </div>
            `;
        });

    }

    document.getElementById("weeklyReportModal").classList.remove("hidden");
    document.getElementById("weeklyReportModal").classList.add("flex");
}

function closeWeeklyReport() {

    document.getElementById("weeklyReportModal").classList.remove("flex");
    document.getElementById("weeklyReportModal").classList.add("hidden");

}
                    </script>

    </div>

    @elseif($type == 'monthly')

    <div class="border border-gray-200 rounded-lg overflow-hidden">
        <div class="overflow-x-auto w-auto">

            <table class="border-collapse max-w-[1080px]">

                <thead class="text-sm">
                    <tr class="bg-gray-100">

                        <th class="sticky left-0 z-30 bg-gray-100 border p-3 min-w-[120px]">
                            Employee
                        </th>

                        @foreach($dates as $date)

                        @php
                        $carbon = \Carbon\Carbon::parse($date);
                        $textColor = $carbon->isSunday()
                        ? 'text-red-500'
                        : '';
                        @endphp

                        <th class="border p-2 text-center min-w-[55px] {{ $textColor }}">
                            {{ $carbon->format('d/m') }}
                        </th>

                        @endforeach

                    </tr>
                </thead>

                <tbody>

                    @foreach($employees as $employee)

                    @php

                    $in = 0;
                    $out = 0;
                    $izin = 0;
                    $sakit = 0;
                    $alpha = 0;

                    $employeeAttendance =
                    $attendances[$employee->user_id]
                    ?? collect();

                    @endphp

                    <tr>

                        <td class="sticky left-0 z-20 bg-white border p-3">
                            {{ $employee->employee_code }}
                            <a href="javascript:void(0)"
                                onclick="showEmployeeDetail('{{ $employee->user_id }}')"
                                class="text-blue-600 hover:text-blue-800 hover:underline">

                                {{ $employee->name }}

                            </a>
                        </td>

                        @foreach($dates as $date)

                        @php

                        $attendance = $employeeAttendance
                        ->where('date', $date)
                        ->first();

                        $leave = $leaveMap[$employee->employee_code][$date] ?? null;

                        $symbol = '-';
                        $class = '';

                        $attendanceDate = \Carbon\Carbon::parse($date);


                        if ($attendance) {

                        if ($attendance->status == 'checkout') {

                        $symbol = 'H';
                        $class = 'bg-green-200';
                        $out++;

                        } elseif ($attendance->status == 'checkin') {

                        $symbol = 'M';
                        $class = 'bg-yellow-200';
                        $in++;

                        }

                        }
                        // Jika tidak ada absensi tetapi ada cuti yang sudah diapprove
                        elseif ($leave) {

                        if ($leave['type'] == 'Cuti Sakit') {

                        $symbol = 'S';
                        $class = 'bg-gray-200';
                        $sakit++;

                        } else {

                        $symbol = 'I';
                        $class = 'bg-blue-200';
                        $izin++;

                        }

                        }
                        // Tidak ada absensi maupun cuti
                        else {

                        $isHoliday = isHolidayAttendance($attendanceDate);

                        // Tanggal di masa depan
                        if ($attendanceDate->isFuture()) {

                        $symbol = '-';
                        $class = 'bg-gray-50';

                        }
                        // Hari libur (Minggu + Sabtu minggu ke-2 & ke-4)
                        elseif ($isHoliday) {

                        $symbol = '-';
                        $class = 'bg-gray-100';

                        }
                        // Hari kerja tetapi tidak ada absensi
                        else {

                        $symbol = 'A';
                        $class = 'bg-red-200';
                        $alpha++;

                        }

                        }


                        @endphp

                        <td class="text-center {{ $class }}">
                            {{ $symbol }}
                        </td>

                        @endforeach

                        @endforeach

                </tbody>

            </table>

            @foreach($employees as $employee)

            @php
            $employeeAttendance =
            $attendances[$employee->user_id]
            ?? collect();

            $locations = $employeeAttendance
            ->pluck('location_name')
            ->unique()
            ->filter();
            @endphp

            <!-- Employee Attendance Detail -->

            <div
                id="employee-data-{{ $employee->user_id }}"
                class="hidden">

                <h4 class="font-semibold text-lg mb-4">
                    {{ $employee->name }}
                    ({{ $employee->employee_code }})
                </h4>

                <div class="overflow-x-auto">

                    <table class="border-collapse min-w-max w-full">

                        <thead>
                            <tr class="bg-gray-100">

                                <th class="border p-3 min-w-[180px]">
                                    Lokasi Kerja
                                </th>

                                @foreach($dates as $date)

                                @php
                                $carbon = \Carbon\Carbon::parse($date);
                                $textColor = $carbon->isSunday()
                                ? 'text-red-500'
                                : '';
                                @endphp

                                <th class="border p-2 text-center min-w-[55px] {{ $textColor }}">
                                    {{ $carbon->format('d/m') }}
                                </th>

                                @endforeach

                            </tr>
                        </thead>

                        <tbody>

                            @foreach($locations as $location)

                            <tr>

                                @php
                                $locationAttendance = $employeeAttendance
                                ->where('location_name', $location)
                                ->first();

                                $city = $locationAttendance?->checkout_city
                                ?: $locationAttendance?->city_name
                                ?: '-';

                                $country = $locationAttendance?->country
                                ?: $locationAttendance?->country;


                                @endphp

                                <td class="border p-3 font-medium bg-gray-50">

                                    <p class="font-semibold">{{ $location }}</p>

                                    <p class="text-sm text-gray-500">
                                        {{ $city }}, {{ $country }}
                                    </p>

                                </td>

                                @foreach($dates as $date)

                                @php

                                $attendanceDate = \Carbon\Carbon::parse($date);

                                $leave = $leaveMap[$employee->employee_code][$date] ?? null;

                                /*
                                |--------------------------------------------------------------------------
                                | Absensi pada lokasi yang sedang ditampilkan
                                |--------------------------------------------------------------------------
                                */

                                $attendance = $employeeAttendance
                                ->where('date', $date)
                                ->where('location_name', $location)
                                ->first();

                                if ($attendance && ($attendance->hide ?? false)) {
                                $attendance = null;
                                }

                                /*
                                |--------------------------------------------------------------------------
                                | Apakah ada absensi di lokasi lain pada tanggal yang sama
                                |--------------------------------------------------------------------------
                                */

                                $attendancePresent = $employeeAttendance
                                ->where('date', $date)
                                ->filter(function ($item) {
                                return !($item->hide ?? false)
                                && in_array($item->status, ['checkin', 'checkout']);
                                })
                                ->first();

                                $symbol = '';
                                $class = '';

                                /*
                                |--------------------------------------------------------------------------
                                | Record disembunyikan (ER / Field Work)
                                |--------------------------------------------------------------------------
                                */

                                if ($attendance && ($attendance->hide ?? false)) {

                                $symbol = '';
                                $class = '';
                                }

                                /*
                                |--------------------------------------------------------------------------
                                | Ada absensi pada lokasi ini
                                |--------------------------------------------------------------------------
                                */

                                elseif ($attendance) {

                                if ($attendance->status == 'checkout') {

                                $symbol = 'H';
                                $class = 'bg-green-200';
                                $out++;

                                } elseif ($attendance->status == 'checkin') {

                                $symbol = 'M';
                                $class = 'bg-yellow-200';
                                $in++;
                                }

                                }

                                /*
                                |--------------------------------------------------------------------------
                                | Tidak ada absensi pada lokasi ini,
                                | tetapi ada cuti
                                |--------------------------------------------------------------------------
                                */

                                elseif ($leave) {

                                // Jika sudah ada H/M di lokasi lain, kosongkan
                                if ($attendancePresent) {

                                $symbol = '';
                                $class = '';

                                } else {

                                if ($leave['type'] == 'Cuti Sakit') {

                                $symbol = 'S';
                                $class = 'bg-gray-200';
                                $sakit++;

                                } else {

                                $symbol = 'I';
                                $class = 'bg-blue-200';
                                $izin++;

                                }
                                }
                                }

                                /*
                                |--------------------------------------------------------------------------
                                | Tidak ada absensi maupun cuti
                                |--------------------------------------------------------------------------
                                */

                                else {

                                // Sudah ada absensi di lokasi lain → kosongkan
                                if ($attendancePresent) {

                                $symbol = '';
                                $class = '';

                                } else {

                                $isHoliday = isHolidayAttendance($attendanceDate);

                                if ($attendanceDate->isFuture()) {

                                $symbol = '-';
                                $class = 'bg-gray-50';

                                }
                                elseif ($isHoliday) {

                                $symbol = '-';
                                $class = 'bg-gray-100';

                                }
                                else {

                                $symbol = 'A';
                                $class = 'bg-red-200';
                                $alpha++;

                                }
                                }

                                }

                                @endphp

                                <td class="border text-center {{ $class }}">
                                    {{ $symbol }}
                                </td>

                                @endforeach

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

            @endforeach

        </div>
    </div>
</div>

<div id="employeeDetailPanel"
    class="hidden mt-5 bg-white border rounded-xl shadow-sm max-w-6xl">

    <div class="flex items-center justify-between px-4 py-3 border-b">

        <h3 class="font-semibold text-lg">
            Detail Absensi
        </h3>

        <div class="flex gap-6">

            <a id="btnExportPdf"
                href="#"
                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition-all duration-200 hover:bg-red-700 hover:shadow-lg active:scale-95">

                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3M5 20h14M7 4h10a2 2 0 012 2v8a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                </svg>

                Export PDF
            </a>
            <script>
                function showEmployee(button) {

                    let userId = button.dataset.userId;
                    let month = button.dataset.month;

                    // isi tombol export
                    document.getElementById('btnExportPdf').href =
                        `/hrd/attendance/export/${userId}?month=${month}`;

                    // tampilkan modal
                    document.getElementById('employeeModal').classList.remove('hidden');
                }
            </script>

            <button
                type="button"
                onclick="closeEmployeeDetail()"
                class="rounded-lg border border-gray-200 p-2 text-gray-500 transition-all hover:border-red-300 hover:bg-red-50 hover:text-red-600 hover:shadow-sm active:scale-95"
                title="Close">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>

            </button>
        </div>


    </div>

    <div id="employeeDetailContent" class="p-4 max-w-[100%]">

    </div>

</div>

@else

<table class="w-full border">

    <thead class="bg-gray-100">

        <tr class="text-left">
            <th class="p-3">Tanggal</th>
            <th class="p-3">Employee</th>
            <th class="p-3">Divisi</th>
            <th class="p-3">Status</th>
            <th class="p-3">Masuk</th>
            <th class="p-3">Keluar</th>
            <th class="p-3">Daily Report</th>
        </tr>

    </thead>

    <tbody class="text-xs">

        @foreach($attendances as $item)

        <tr class="border-t">

            <td class="p-3">
                {{ $item->date }}
            </td>

            <td class="p-3">
                <p>{{ $item->name }}</p>
                <p class="text-xs font-semibold">{{ $item->employee_code }}</p>
            </td>


            <td class="p-3">
                {{ $item->division }}
            </td>


            <td class="p-3">
                <span class="px-3 py-1 rounded-full text-sm font-medium
        {{ $item->status == 'checkin'
            ? 'bg-green-100 text-green-700'
            : 'bg-blue-100 text-blue-700' }}">
                    {{ $item->status == 'checkin' ? 'Hadir' : 'Pulang' }}
                </span>
            </td>

            <td class="p-3">
                {{ $item->check_in_time ?? '-' }}
            </td>

            <td class="p-3">
                {{ $item->check_out_time ?? '-' }}
            </td>

            <td class="p-3">
                <button
                    onclick="openReportModal(
    '{{ asset('storage/'.$item->photo) }}',
    @js($item->name),
    '{{ $item->date }}',
    @js($item->to_do),
    @js($item->daily_report)
)"
                    class="px-3 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Show Report
                </button>
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endif



<!-- Overlay -->
<div id="reportModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">

    <!-- Modal -->
    <div
        class="relative bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden animate-[fadeIn_.2s_ease]">

        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b">

            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    Daily Activity Report
                </h2>

                <p class="text-sm text-gray-500">
                    Employee Daily Report
                </p>
            </div>

            <button
                onclick="closeReportModal()"
                class="w-10 h-10 rounded-full hover:bg-red-100 text-gray-500 hover:text-red-600 transition">

                <i class="fa-solid fa-xmark text-xl"></i>

            </button>

        </div>

        <!-- Body -->
        <div class="p-6">

            <!-- Employee -->
            <div class="flex items-center gap-5 mb-6">

                <img
                    id="reportPhoto"
                    src=""
                    onclick="openImageModal(this.src)"
                    class="w-24 h-24 rounded-full object-cover border-4 border-blue-100 shadow">
                <!-- Image Preview Modal -->
                <div
                    id="imageModal"
                    class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[9999]">

                    <button
                        onclick="closeImageModal()"
                        class="absolute top-6 right-8 text-white text-4xl hover:text-red-400">
                        &times;
                    </button>

                    <img
                        id="previewImage"
                        src=""
                        class="max-w-[90vw] max-h-[90vh] rounded-xl shadow-2xl object-contain">
                </div>

                <div>

                    <h3
                        id="reportEmployee"
                        class="text-xl font-bold text-gray-800">
                    </h3>

                    <p
                        id="reportDate"
                        class="text-gray-500 mt-1">
                    </p>

                </div>

            </div>

            {{-- To Do --}}
            <div class="mb-5">

                <p class="text-sm font-semibold text-gray-600 mb-2">
                    To Do
                </p>

                <div class="border rounded-lg p-4 bg-blue-50 min-h-[80px]">
                    <ul id="reportTodo"
                        class="list-disc list-inside space-y-2 text-sm text-gray-700">
                    </ul>
                </div>

            </div>

            {{-- Daily Report --}}
            <div>

                <p class="text-sm font-semibold text-gray-600 mb-2">
                    Daily Report
                </p>

                <div class="border rounded-lg p-4 bg-gray-50 min-h-[180px]">
                    <ul id="reportContent"
                        class="list-disc list-inside space-y-2 text-sm text-gray-700">
                    </ul>
                </div>

            </div>

        </div>

        <!-- Footer -->
        <div class="border-t px-6 py-4 flex justify-end bg-gray-50">

            <button
                onclick="closeReportModal()"
                class="px-5 py-2 rounded-lg bg-gray-700 hover:bg-gray-800 text-white transition">

                Close

            </button>

        </div>

    </div>

</div>


<script>
    // Weekly Activity
    function createList(text) {

        if (!text) {
            return '<li class="text-gray-400">Tidak ada data</li>';
        }

        return text
            .split(',')
            .map(item => item.trim())
            .filter(item => item !== '')
            .map(item => `<li>${item}</li>`)
            .join('');
    }

    

    function openImageModal(src) {

        if (!src) return;

        document.getElementById('previewImage').src = src;

        const modal = document.getElementById('imageModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeImageModal() {

        const modal = document.getElementById('imageModal');

        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    // Klik area hitam untuk menutup
    document.getElementById('imageModal').addEventListener('click', function(e) {

        if (e.target === this) {
            closeImageModal();
        }

    });

    // Tekan ESC untuk menutup
    document.addEventListener('keydown', function(e) {

        if (e.key === 'Escape') {
            closeImageModal();
        }

    });

    function createTaskList(elementId, text) {

        const container = document.getElementById(elementId);

        container.innerHTML = '';

        if (!text || text.trim() === '') {
            container.innerHTML = `
            <li class="list-none text-gray-400 italic">
                Tidak ada data.
            </li>
        `;
            return;
        }

        text.split(',')
            .map(item => item.trim())
            .filter(item => item.length > 0)
            .forEach(item => {
                container.innerHTML += `
                <li class="mb-2">${item}</li>
            `;
            });
    }

    function openReportModal(photo, employee, date, todo, report) {

        let formattedDate = '-';

        if (date) {
            const d = new Date(date);

            if (!isNaN(d.getTime())) {
                formattedDate = d.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
            }
        }

        document.getElementById('reportPhoto').src =
            photo && photo !== '' ? photo : '/images/default-avatar.png';

        document.getElementById('reportEmployee').textContent = employee ?? '-';
        document.getElementById('reportDate').textContent = formattedDate;

        // Buat list To Do
        createTaskList('reportTodo', todo);

        // Buat list Daily Report
        createTaskList('reportContent', report);

        const modal = document.getElementById('reportModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeReportModal() {

        const modal = document.getElementById('reportModal');

        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    // Klik area luar modal untuk menutup
    document.getElementById('reportModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeReportModal();
        }
    });

    const exportPdfRoute = "{{ route('hrd.attendance.export.pdf', ['employee' => '__ID__']) }}";

    function showEmployeeDetail(userId) {

        const source = document.getElementById('employee-data-' + userId);

        document.getElementById('employeeDetailContent').innerHTML = source.innerHTML;

        const month = document.getElementById('month')?.value || '{{ request("month") }}';

        document.getElementById('btnExportPdf').href =
            exportPdfRoute.replace('__ID__', userId) + '?month=' + month;

        document.getElementById('employeeDetailPanel').classList.remove('hidden');

        document.getElementById('employeeDetailPanel').scrollIntoView({
            behavior: 'smooth'
        });
    }
</script>

</div>

@endsection