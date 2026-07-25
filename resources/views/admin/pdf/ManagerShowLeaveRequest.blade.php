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

    <title>Leave Request</title>

</head>

<body>
    <div class="max-w-6xl mx-auto bg-white p-8 text-sm">

        <!-- Header -->
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-4xl font-bold">
                    Yayasan Al Khair Indonesia
                </h1>

                <div class="mt-2 text-sm leading-relaxed">
                    <p>
                        Main Office: Citra Indah City, Ruko C Orchid Boulevard BE 0A No.20
                    </p>
                    <p>
                        Jonggol, Bogor, Jawa Barat, Indonesia 16830
                    </p>
                    <p>
                        Email: info@alkhair.or.id | Website: alkhair.or.id
                    </p>
                    <p>
                        Tel: +62 21 89930365 | Call Center 24 H: +62 812 1719 0500
                    </p>
                </div>
            </div>
            <img src="{{ asset('storage/logo/akf_logo.png') }}"
                class="h-32"
                alt="Logo">
        </div>

        <div class="border-t-4 border-double border-black mt-4"></div>

        <!-- Title -->
        <h2 class="text-center text-5xl font-bold mt-4 mb-6">
            Leave Application Form
        </h2>

        <!-- Employee Information -->
        <div class="border border-gray-700">
            <div class="grid grid-cols-12 border-b border-gray-700">
                <div class="col-span-4 font-bold p-3 border-r border-gray-700">
                    Employee Name / Nama Karyawan
                </div>
                <div class="col-span-8 p-3">{{ $leave->employee_name }}</div>
            </div>

            <div class="grid grid-cols-12 border-b border-gray-700">
                <div class="col-span-4 font-bold p-3 border-r border-gray-700">
                    Position / Jabatan
                </div>
                <div class="col-span-8 p-3">{{ $leave->division_name }}</div>
            </div>

            <div class="grid grid-cols-12">
                <div class="col-span-4 font-bold p-3 border-r border-gray-700">
                    Location / Lokasi
                </div>
                <div class="col-span-8 p-3"> {{ $leave->base_location }}</div>
            </div>
        </div>

        <!-- Leave Type -->
        <div class="mt-5">
            <div class="font-bold">
                Apply For:
            </div>

            <div class="grid grid-cols-4 gap-y-4 mt-3">

                @foreach($leaveTypes as $type)

                <label class="flex items-center">

                    <input
                        type="checkbox"
                        disabled
                        class="mr-3 h-4 w-4"
                        {{ $leave->leave_type_id == $type->id ? 'checked' : '' }}>

                    <span>{{ $type->leave_type }}</span>

                </label>

                @endforeach

            </div>
        </div>

        <!-- Duration -->
        <div class="border border-gray-700 mt-5 p-3">
            <div class="font-bold">
                Requested Duration / Jangka waktu cuti yang diajukan
            </div>

            <div class="grid grid-cols-3 gap-8 mt-4">
                <div>
                    <label class="font-semibold">From:</label>
                    <div class="border-b border-black h-8">{{ \Carbon\Carbon::parse($leave->start_date)->format('d M Y') }}</div>
                </div>

                <div>
                    <label class="font-semibold">Until:</label>
                    <div class="border-b border-black h-8">{{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}</div>
                </div>

                <div>
                    <label class="font-semibold">Total No. of Days:</label>
                    <div class="border-b border-black h-8">{{ $leave->total_days }}</div>
                </div>
            </div>
        </div>

        <!-- Reason -->
        <div class="border border-gray-700 mt-5 p-3">
            <div class="font-bold">
                Reason / Alasan:
            </div>

            <div class="h-24">{{$leave->reason}}</div>
        </div>

        <!-- Replacement -->
        <div class="border border-gray-700 mt-5 p-3">
            <div class="font-bold">
                During the applicant's absence, duties will be performed by /
                Selama masa cuti tugas akan digantikan oleh:
            </div>

            <div class="h-16">{{ $leave->replacement_employee }}</div>
        </div>

        <!-- Contact -->
        <div class="border border-gray-700 mt-5 p-3">
            <div class="font-bold">
                Address and Contact Number During Leave /
                Alamat dan nomor telepon selama masa cuti:
            </div>

            <div class="h-24">{{ $leave->emergency_contact }} - {{ $leave->emergency_address }}</div>
        </div>

        <!-- Signatures -->
        <div class="grid grid-cols-2 mt-10">
            <div class="text-center flex flex-col items-center">
                <div class="font-bold">
                    Applied by,
                </div>

                <div>Employee</div>

                <div class="h-24 flex items-center justify-center">
                    @if($leave->signature)
                    <img src="{{ Storage::url($leave->signature) }}"
                        alt="Signature"
                        class="max-h-20 object-contain">
                    @endif
                </div>

                <div>{{$leave->employee_name}}</div>
            </div>

            <div class="text-center flex flex-col items-center">
                <div class="font-bold">
                    Checked by,
                </div>

                <div>Manager / Head</div>

                <div class="h-24">
                    @if($approvalStep1 && $approvalStep1->status == 'Approved')

                    <img src="{{ asset('storage/signatures/DigitalSignatureHeadOfficeBogor.png') }}"
                        alt="Signature"
                        class="max-h-20 object-contain">

                    @endif
                </div>

                <div>{{ $approversHeadOffice->approver_name ?? 'Name & Signature'}}</div>
            </div>
        </div>

        <!-- HR Section -->
        <div class="mt-8 bg-gray-300 border border-gray-700 text-center font-bold py-2">
            To be completed by HR Department / Diisi oleh HR Department
        </div>

        <table class="w-full border-collapse border border-gray-700 text-xs">
            <thead>
                <tr class="bg-gray-100">
                    <th rowspan="2" class="border p-2">No</th>
                    <th rowspan="2" class="border p-2">Type of Leave</th>

                    <th colspan="3" class="border p-2">
                        Requested Date
                    </th>

                    <th colspan="3" class="border p-2">
                        Status Before
                    </th>

                    <th colspan="3" class="border p-2">
                        Approved Date
                    </th>

                    <th colspan="2" class="border p-2">
                        Status After
                    </th>
                </tr>

                <tr class="bg-gray-100">
                    <th class="border p-2">From</th>
                    <th class="border p-2">To</th>
                    <th class="border p-2">Days</th>

                    <th class="border p-2">Yearly</th>
                    <th class="border p-2">To Date</th>
                    <th class="border p-2">Bal</th>

                    <th class="border p-2">From</th>
                    <th class="border p-2">To</th>
                    <th class="border p-2">Days</th>

                    <th class="border p-2">To Date</th>
                    <th class="border p-2">Bal</th>
                </tr>
            </thead>

            <tbody>
                @foreach([
                'Annual',
                'R & R',
                'Maternity',
                'Paternity',
                'CTO',
                'Unpaid',
                'Others'
                ] as $index => $type)
                <tr>
                    <td class="border p-2">{{ $index + 1 }}</td>
                    <td class="border p-2">{{ $type }}</td>

                    @for($i=0; $i<11; $i++)
                        <td class="border p-2 h-10">
                        </td>
                        @endfor
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Remarks -->
        <div class="border border-t-0 border-gray-700 p-3 h-24">
            <strong>Remarks from Admin / HR Department:</strong>
        </div>

        <!-- Approval -->
        <div class="grid grid-cols-2 mt-8">
            <div class="text-center flex flex-col items-center">
                <div class="font-bold ">
                    Agreed by,
                </div>

                <div>HR Officer</div>

                <div class="h-24">
                    @if($approvalStep2 && $approvalStep2->status == 'Approved')

                    <img src="{{ asset('storage/signatures/Digital_Signature_HRD.png') }}"
                        alt="Signature"
                        class="max-h-20 object-contain">

                    @endif
                </div>

                <div>{{ $approverHRD->approver_name ?? 'Name & Signature'}}</div>
            </div>

            <div class="text-center flex flex-col items-center">
                <div class="font-bold">
                    Approved By,
                </div>

                <div>Country Director</div>

                <div class="h-24">
                    @if($approvalStep3 && $approvalStep3->status == 'approved')

                    <img src="{{ asset('storage/signatures/Digital_Signature_CD.png') }}"
                        alt="Signature"
                        class="max-h-20 object-contain">

                    @endif
                </div>

                <div>{{ $approverCD->approver_name ?? 'Name & Signature'}}</div>
            </div>
        </div>

    </div>

    {{-- ===========================================================
     HALAMAN 2 - MEDICAL ATTACHMENT
=========================================================== --}}
    @if($leave->leave_type == 'Cuti Sakit'
    && $leave->medical_attachment)

    {{-- Garis Pemisah --}}
    <div style="margin:40px 0;">
        <hr style="border:0;border-top:3px dashed #999;">
        <p style="text-align:center;color:#777;font-size:12px;margin-top:8px;">
            Halaman Berikutnya - Medical Attachment
        </p>
    </div>

    <div style="page-break-before: always;"></div>

    <!-- Halaman 2 -->
    <h2 style="text-align:center;font-size:22px;font-weight:bold;margin-bottom:20px;">
        Medical Attachment
    </h2>

    <img
        src="{{asset('storage/'.$leave->medical_attachment) }}"
        style="width:100%;height:auto;">

    @endif

</body>