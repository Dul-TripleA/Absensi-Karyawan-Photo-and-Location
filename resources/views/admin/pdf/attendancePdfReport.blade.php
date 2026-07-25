<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        @page {
            margin: 10px;
            size: A4 landscape;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 3px;
            text-align: center;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .subtitle {
            font-size: 15px;
            font-weight: bold;
        }

        .left {
            text-align: left;
        }

        .gray {
            background: #bfbfbf;
        }

        .red {
            background: #ff0000;
            color: #000;
        }

        .green {
            background: #92d050;
        }

        .yellow {
            background: #ffd966;
        }

        .blue {
            background: #9dc3e6;
        }

        .empty {
            background: #fff;
        }

        .header {
            background: #efefef;
            font-weight: bold;
        }

        .section {
            margin-top: 15px;
        }
    </style>

</head>

<body>

    <table border="0" style="border:none">

        <tr>

            <td style="border:none;width:130px">

                {{-- Logo --}}
                {{-- <img src="{{ public_path('logo.png') }}" width="80"> --}}

            </td>

            <td style="border:none">

                <div class="title">
                    Al Khair INDONESIA
                </div>

                <div class="subtitle">
                    PAYROLL TIME SHEET
                </div>

            </td>

        </tr>

    </table>

    <br>

    <table border="0" style="border:none">

        <tr>

            <td style="border:none;width:120px"><b>NAME :</b></td>

            <td style="border:none">
                {{ $employee->name }}
            </td>

            <td style="border:none;width:100px"><b>PERIOD :</b></td>

            <td style="border:none">
                {{ $startDate->format('d M') }}
                -
                {{ $endDate->format('d M Y') }}
            </td>

        </tr>

        <tr>

            <td style="border:none"><b>DESIGNATION :</b></td>

            <td style="border:none">
                {{ $employee->division_name ?? '-' }}
            </td>

            <td style="border:none"><b>OFFICE :</b></td>

            <td style="border:none">
                {{ $employee->base_location ?? '-' }}
            </td>

        </tr>

    </table>

    <br>

    <table>

        <thead>

            <tr>

                <th class="header">
                    DESCRIPTION
                </th>

                <th class="header">
                    DEPT
                </th>

                @foreach($dates as $date)

                @php

                $carbon = \Carbon\Carbon::parse($date);

                $class = isHolidayAttendance($carbon)
                ? 'gray'
                : '';

                @endphp

                <th class="{{ $class }}">

                    {{ $carbon->format('d') }}

                </th>

                @endforeach

                <th class="header">
                    Present
                </th>

                <th class="header">
                    Sick
                </th>

                <th class="header">
                    Leave
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($rows as $row)

            <tr>

                <td class="left">
                    {{ $row['location'] }}
                </td>

                <td>
                    {{ $row['department'] }}
                </td>

                @foreach($dates as $date)

                @php

                $carbon = \Carbon\Carbon::parse($date);

                $day = $row['days'][$date] ?? [];

                $value = $day['symbol'] ?? '';

                $status = $day['status'] ?? '';

                $class = '';

                switch ($status) {

                case 'checkout':
                $class = 'green';
                break;

                case 'checkin':
                $class = 'yellow';
                break;

                case 'izin':
                $class = 'blue';
                break;

                case 'sakit':
                $class = 'blue';
                break;

                case 'alpha':
                $class = 'white';
                break;
                }

                if (isHolidayAttendance($carbon)) {
                $class='gray';
                }

                @endphp

                <td class="{{ $class }}">
                    {{ $value }}
                </td>

                @endforeach

                <td>{{ $row['present'] }}</td>

                <td>{{ $row['sick'] }}</td>

                <td>{{ $row['leave'] }}</td>
            </tr>

            @endforeach

            <tr>

                <td class="left"><b>Total</b></td>

                <td></td>

                @foreach($dates as $date)
                <td></td>
                @endforeach

                <td>
                    <b>{{ collect($rows)->sum('present') }}</b>
                </td>

                <td>
                    <b>{{ collect($rows)->sum('sick') }}</b>
                </td>

                <td>
                    <b>{{ collect($rows)->sum('leave') }}</b>
                </td>


            </tr>

        </tbody>

    </table>

    <br><br>

    <table border="0" style="border:none">

        <tr>

            <td style="border:none;width:50%">
                <b>Signature :</b>
            </td>

            <td style="border:none">

                <b>Approved by :</b>

            </td>

        </tr>

        <tr>

            <td style="border:none;height:60px">

            </td>

            <td style="border:none;text-align:center">

                _________________________

                <br>

                Line Manager / Head Office

            </td>

        </tr>

    </table>

    <br>

    <table border="0" style="border:none">

        <tr>

            <td style="border:none;width:120px">
                <b>Notes :</b>
            </td>

            <td class="red" style="width:80px">
                &nbsp;
            </td>

            <td style="border:none">
                Public Holiday
            </td>

        </tr>

        <tr>

            <td style="border:none"></td>

            <td class="gray"></td>

            <td style="border:none">
                Sunday
            </td>

        </tr>

    </table>
    

    <div style="page-break-before: always;"></div>

    <h2 style="text-align:center; margin-bottom:20px;">
        TO DO & DAILY REPORT
    </h2>

    <table width="100%" border="1" cellspacing="0" cellpadding="6">

        <thead style="background:#efefef;">
            <tr>
                <th width="15%">Tanggal</th>
                <th width="40%">To Do</th>
                <th width="45%">Daily Report</th>
            </tr>
        </thead>

        <tbody>

            @forelse($employeeAttendance as $attendance)

            <tr>

                <td style="vertical-align:top">
                    {{ \Carbon\Carbon::parse($attendance->date)->translatedFormat('d F Y') }}
                </td>

                <td>

                    @php
                    $todos = array_filter(array_map('trim', explode(',', $attendance->to_do ?? '')));
                    @endphp

                    @if(count($todos))

                    <ul style="margin:0;padding-left:15px;">

                        @foreach($todos as $todo)
                        <li>{{ $todo }}</li>
                        @endforeach

                    </ul>

                    @else

                    -

                    @endif

                </td>

                <td>

                    @php
                    $reports = array_filter(array_map('trim', explode(',', $attendance->daily_report ?? '')));
                    @endphp

                    @if(count($reports))

                    <ul style="margin:0;padding-left:15px;">

                        @foreach($reports as $report)
                        <li>{{ $report }}</li>
                        @endforeach

                    </ul>

                    @else

                    -

                    @endif

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="3" align="center">
                    Tidak ada data.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</body>

</html>