<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Request</title>
</head>

<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #ffffff;">
    <!-- Container diatur dengan standar lebar A4 (~794px untuk resolusi 96 DPI) dan padding lebih ketat agar tidak memakan baris baru -->
    <div style="width: 500px; margin: 0 auto; background-color: #ffffff; padding: 20px; font-size: 11px; color: #000000; line-height: 1.3; box-sizing: border-box;">

        <!-- Header -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 8px;">
            <tr>
                <td style="vertical-align: top; text-align: left;">
                    <h1 style="font-size: 22px; font-weight: bold; margin: 0 0 4px 0;">
                        Yayasan Al Khair Indonesia
                    </h1>
                    <div style="font-size: 11px; line-height: 1.4; color: #000000;">
                        <p style="margin: 0;">Main Office: Citra Indah City, Ruko C Orchid Boulevard BE 0A No.20</p>
                        <p style="margin: 0;">Jonggol, Bogor, Jawa Barat, Indonesia 16830</p>
                        <p style="margin: 0;">Email: info@alkhair.or.id | Website: alkhair.or.id</p>
                        <p style="margin: 0;">Tel: +62 21 89930365 | Call Center 24 H: +62 812 1719 0500</p>
                    </div>
                </td>
                <td style="vertical-align: top; text-align: right; width: 110px;">
                    <img src="file://{{ public_path('storage/logo/akf_logo.png') }}" style="height: 75px; width: auto; object-fit: contain;" alt="Logo">
                </td>
            </tr>
        </table>

        <div style="border-top: 3px double #000000; margin-top: 5px; margin-bottom: 10px;"></div>

        <!-- Title -->
        <h2 style="text-align: center; font-size: 20px; font-weight: bold; margin-top: 5px; margin-bottom: 15px;">
            Leave Application Form
        </h2>

        <!-- Employee Information -->
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #4a5568; margin-bottom: 12px; font-size: 11px;">
            <tr style="border-bottom: 1px solid #4a5568;">
                <td style="width: 30%; font-weight: bold; padding: 6px 10px; border-right: 1px solid #4a5568; background-color: #f8fafc;">
                    Employee Name / Nama Karyawan
                </td>
                <td style="width: 70%; padding: 6px 10px;">{{ $leave->employee_name }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #4a5568;">
                <td style="font-weight: bold; padding: 6px 10px; border-right: 1px solid #4a5568; background-color: #f8fafc;">
                    Position / Jabatan
                </td>
                <td style="padding: 6px 10px;">{{ $leave->division_name }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; padding: 6px 10px; border-right: 1px solid #4a5568; background-color: #f8fafc;">
                    Location / Lokasi
                </td>
                <td style="padding: 6px 10px;">{{ $leave->base_location }}</td>
            </tr>
        </table>

        <!-- Leave Type -->
        <div style="margin-bottom: 12px;">
            <div style="font-weight: bold; margin-bottom: 6px;">
                Apply For:
            </div>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    @foreach($leaveTypes as $index => $type)
                    <td style="width: 25%; padding: 4px 2px; vertical-align: middle;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" disabled style="margin-right: 6px; width: 13px; height: 13px; vertical-align: middle;" {{ $leave->leave_type_id == $type->id ? 'checked' : '' }}>
                            <span style="vertical-align: middle; font-size: 10.5px;">{{ $type->leave_type }}</span>
                        </label>
                    </td>
                    @if(($index + 1) % 4 == 0)
                </tr>
                <tr>
                    @endif
                    @endforeach
                </tr>
            </table>
        </div>

        <!-- Duration -->
        <div style="border: 1px solid #4a5568; padding: 10px; margin-bottom: 12px;">
            <div style="font-weight: bold; margin-bottom: 8px;">
                Requested Duration / Jangka waktu cuti yang diajukan
            </div>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 33.33%; padding-right: 15px;">
                        <label style="font-weight: 600; display: block; margin-bottom: 2px;">From:</label>
                        <div style="border-bottom: 1px solid #000000; height: 22px; line-height: 22px;">{{ \Carbon\Carbon::parse($leave->start_date)->format('d M Y') }}</div>
                    </td>
                    <td style="width: 33.33%; padding-right: 15px;">
                        <label style="font-weight: 600; display: block; margin-bottom: 2px;">Until:</label>
                        <div style="border-bottom: 1px solid #000000; height: 22px; line-height: 22px;">{{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}</div>
                    </td>
                    <td style="width: 33.33%;">
                        <label style="font-weight: 600; display: block; margin-bottom: 2px;">Total No. of Days:</label>
                        <div style="border-bottom: 1px solid #000000; height: 22px; line-height: 22px;">{{ $leave->total_days }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Reason -->
        <div style="border: 1px solid #4a5568; padding: 10px; margin-bottom: 12px;">
            <div style="font-weight: bold; margin-bottom: 4px;">
                Reason / Alasan:
            </div>
            <div style="min-height: 35px;">{{$leave->reason}}</div>
        </div>

        <!-- Replacement -->
        <div style="border: 1px solid #4a5568; padding: 10px; margin-bottom: 12px;">
            <div style="font-weight: bold; margin-bottom: 4px;">
                During the applicant's absence, duties will be performed by / Selama masa cuti tugas akan digantikan oleh:
            </div>
            <div style="min-height: 25px;">{{ $leave->replacement_employee }}</div>
        </div>

        <!-- Contact -->
        <div style="border: 1px solid #4a5568; padding: 10px; margin-bottom: 15px;">
            <div style="font-weight: bold; margin-bottom: 4px;">
                Address and Contact Number During Leave / Alamat dan nomor telepon selama masa cuti:
            </div>
            <div style="min-height: 35px;">{{ $leave->emergency_contact }} - {{ $leave->emergency_address }}</div>
        </div>

        <!-- Signatures (Applied & Checked) -->
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
            <tr>
                <td style="width: 50%; text-align: center; vertical-align: top;">
                    <div style="font-weight: bold;">Applied by,</div>
                    <div style="margin-bottom: 5px; font-size: 10px; color: #4a5568;">Employee</div>
                    <div style="height: 60px; display: table; width: 100%;">
                        <div style="display: table-cell; vertical-align: middle;">
                            @if($leave->signature)
                            <img src="file://{{ public_path('storage/' . $leave->signature) }}" alt="Signature" style="max-height: 55px; max-width: 150px; object-fit: contain;">
                            @endif
                        </div>
                    </div>
                    <div style="font-weight: bold; text-decoration: underline; margin-top: 5px;">{{$leave->employee_name}}</div>
                </td>
                <td style="width: 50%; text-align: center; vertical-align: top;">
                    <div style="font-weight: bold;">Checked by,</div>
                    <div style="margin-bottom: 5px; font-size: 10px; color: #4a5568;">Manager / Head</div>
                    <div style="height: 60px; display: table; width: 100%;">
                        <div style="display: table-cell; vertical-align: middle;">
                            @if($approvalStep1 && $approvalStep1->status == 'Approved')
                            <img src="file://{{ public_path('storage/signatures/DigitalSignatureHeadOfficeBogor.png') }}" alt="Signature" style="max-height: 55px; max-width: 150px; object-fit: contain;">
                            @endif
                        </div>
                    </div>
                    <div style="font-weight: bold; text-decoration: underline; margin-top: 5px;">{{ $approversHeadOffice->approver_name ?? 'Name & Signature'}}</div>
                </td>
            </tr>
        </table>

        <!-- HR Section Header -->
        <div style="background-color: #cbd5e1; border: 1px solid #4a5568; text-align: center; font-weight: bold; padding: 5px 0; margin-bottom: 6px; font-size: 11px;">
            To be completed by HR Department / Diisi oleh HR Department
        </div>

        <!-- HR Table -->
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #4a5568; font-size: 10px; text-align: center;">
            <thead>
                <tr style="background-color: #f1f5f9;">
                    <th rowspan="2" style="border: 1px solid #4a5568; padding: 4px;">No</th>
                    <th rowspan="2" style="border: 1px solid #4a5568; padding: 4px; text-align: left; width: 90px;">Type of Leave</th>
                    <th colspan="3" style="border: 1px solid #4a5568; padding: 4px;">Requested Date</th>
                    <th colspan="3" style="border: 1px solid #4a5568; padding: 4px;">Status Before</th>
                    <th colspan="3" style="border: 1px solid #4a5568; padding: 4px;">Approved Date</th>
                    <th colspan="2" style="border: 1px solid #4a5568; padding: 4px;">Status After</th>
                </tr>
                <tr style="background-color: #f1f5f9;">
                    <th style="border: 1px solid #4a5568; padding: 4px;">From</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">To</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">Days</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">Yearly</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">To Date</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">Bal</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">From</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">To</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">Days</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">To Date</th>
                    <th style="border: 1px solid #4a5568; padding: 4px;">Bal</th>
                </tr>
            </thead>
            <tbody>
                @foreach(['Annual', 'R & R', 'Maternity', 'Paternity', 'CTO', 'Unpaid', 'Others'] as $index => $type)
                <tr>
                    <td style="border: 1px solid #4a5568; padding: 3px;">{{ $index + 1 }}</td>
                    <td style="border: 1px solid #4a5568; padding: 3px; text-align: left; font-weight: bold;">{{ $type }}</td>
                    @for($i=0; $i<11; $i++)
                        <td style="border: 1px solid #4a5568; padding: 3px; height: 18px;">
                        </td>
                        @endfor
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Remarks -->
        <div style="border: 1px solid #4a5568; border-top: none; padding: 8px; min-height: 40px; margin-bottom: 15px;">
            <strong>Remarks from Admin / HR Department:</strong>
        </div>

        <!-- Approval (HR & Country Director) -->
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; text-align: center; vertical-align: top;">
                    <div style="font-weight: bold;">Agreed by,</div>
                    <div style="margin-bottom: 5px; font-size: 10px; color: #4a5568;">HR Officer</div>
                    <div style="height: 60px; display: table; width: 100%;">
                        <div style="display: table-cell; vertical-align: middle;">
                            @if($approvalStep2 && $approvalStep2->status == 'Approved')
                            <img src="file://{{ public_path('storage/signatures/Digital_Signature_HRD.png') }}" alt="Signature" style="max-height: 55px; max-width: 150px; object-fit: contain;">
                            @endif
                        </div>
                    </div>
                    <div style="font-weight: bold; text-decoration: underline; margin-top: 5px;">{{ $approverHRD->approver_name ?? 'Name & Signature'}}</div>
                </td>
                <td style="width: 50%; text-align: center; vertical-align: top;">
                    <div style="font-weight: bold;">Approved By,</div>
                    <div style="margin-bottom: 5px; font-size: 10px; color: #4a5568;">Country Director</div>
                    <div style="height: 60px; display: table; width: 100%;">
                        <div style="display: table-cell; vertical-align: middle;">
                            @if($approvalStep3 && $approvalStep3->status == 'Approved')
                            <img src="file://{{ public_path('storage/signatures/Digital_Signature_CD.png') }}"
                                alt="Signature"
                                style="max-height:55px; max-width:150px; object-fit:contain;">
                            @endif
                        </div>
                    </div>
                    <div style="font-weight: bold; text-decoration: underline; margin-top: 5px;">{{ $approverCD->approver_name ?? 'Name & Signature'}}</div>
                </td>
            </tr>
        </table>

    </div>

    {{-- ===========================================================
     HALAMAN 2 - MEDICAL ATTACHMENT
    =========================================================== --}}
    @if($leave->leave_type == 'Cuti Sakit' && $leave->medical_attachment)

    {{-- Garis Pemisah --}}
    <div style="margin: 40px 0; text-align: center;">
        <hr style="border: 0; border-top: 3px dashed #999999; margin-bottom: 8px;">
        <span style="color: #777777; font-size: 12px;">Halaman Berikutnya - Medical Attachment</span>
    </div>

    <div style="page-break-before: always;"></div>

    <!-- Halaman 2 -->
    <div style="max-width: 1100px; margin: 0 auto; padding: 30px;">
        <h2 style="text-align: center; font-size: 24px; font-weight: bold; margin-bottom: 20px;">
            Medical Attachment
        </h2>
        <div style="text-align: center;">
            <img src="file://{{ public_path('storage/' . $leave->medical_attachment) }}" style="width: 100%; max-width: 800px; height: auto; border: 1px solid #ddd; padding: 5px;" alt="Medical Attachment">
        </div>
    </div>

    @endif

</body>

</html>