<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Izin / Cuti</title>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@5/dist/signature_pad.umd.min.js"></script>
        <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen py-10">
    <div class="max-w-5xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden"> <!-- Header -->
            <div class="bg-blue-600 px-8 py-6">
                <h1 class="text-2xl font-bold text-white"> Form Pengajuan Izin / Cuti </h1>
                <p class="text-blue-100 mt-1"> Lengkapi data berikut untuk mengajukan izin atau cuti. </p>
            </div>
            <form action="{{ route('attendance.leave-request.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="p-8">
                @csrf
                <div class="grid md:grid-cols-2 gap-6">
                    <input type="hidden"
                        name="employee_code"
                        value="{{ $employee->employee_code }}">
                    <!-- Jenis Izin -->
                    <div> <label class="block text-sm font-semibold text-gray-700 mb-2"> Jenis Izin / Cuti </label>
                        <select
                            id="leave_type"
                            name="leave_type_id"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

                            <option value="">Pilih Jenis Izin</option>

                            @foreach ($leaveTypes as $leaveType)
                            <option value="{{ $leaveType->id }}"
                                data-name="{{ $leaveType->leave_type }}">
                                {{ $leaveType->leave_type }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jenis Lainnya -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Jika Lainnya
                        </label>
                        <input
                            type="text"
                            id="other_leave_type"
                            name="other_leave_type"
                            disabled
                            placeholder="Masukkan jenis izin"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <!-- Tanggal Mulai -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2"> Tanggal Mulai
                        </label>
                        <input
                            type="date"
                            id="start_date"
                            name="start_date"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3" required>
                    </div> <!-- Tanggal Selesai -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2"> Tanggal Selesai
                        </label>
                        <input
                            type="date"
                            id="end_date"
                            name="end_date"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3" required>
                    </div> <!-- Jumlah Hari -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2"> Jumlah Hari
                        </label>
                        <input
                            type="number"
                            id="total_days"
                            name="total_days"
                            readonly
                            placeholder="0"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-gray-100">
                    </div>
                    <!-- Pengganti -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2"> Pengganti Tugas
                        </label>
                        <input type="text" name="replacement_employee" placeholder="Nama pengganti" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <!-- Kontak -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor Kontak
                        </label>
                        <input name="emergency_contact" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" type="number" required>
                    </div>
                </div>
                <!-- Alamat -->
                <div class="mt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2"> Alamat Selama Izin / Cuti </label> <textarea name="emergency_address" rows="3" placeholder="Masukkan alamat lengkap" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                </div>
                <!-- Alasan -->
                <div class="mt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2"> Alasan Pengajuan </label>
                    <textarea name="reason" rows="5" placeholder="Tuliskan alasan pengajuan" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                </div>
                <div id="medical_attachment_container" class="hidden md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Lampiran Surat Keterangan Sakit
                    </label>

                    <input
                        type="file"
                        id="medical_attachment"
                        name="medical_attachment"
                        accept="image/*,.pdf"
                        disabled
                        class="block w-full rounded-xl border border-gray-300 bg-white px-4 py-3
                            file:mr-4 file:rounded-lg file:border-0
                            file:bg-blue-600 file:px-4 file:py-2
                            file:text-white hover:file:bg-blue-700">

                    <p class="mt-2 text-xs text-gray-500">
                        Upload foto surat dokter atau file PDF (JPG, PNG, PDF).
                    </p>
                </div>

                <div class="mt-6">

                    <label class="block text-sm font-semibold mb-2">
                        Digital Signature
                    </label>

                    <div class="border rounded-xl overflow-hidden bg-white max-w-xl">

                        <canvas
                            id="signature-pad"
                            class="w-full"
                            style="height:220px;">
                        </canvas>

                    </div>

                    <input
                        type="hidden"
                        name="signature"
                        id="signature">

                    <button
                        type="button"
                        id="clear-signature"
                        class="mt-3 px-4 py-2 bg-gray-200 rounded-lg">
                        Clear
                    </button>

                </div>

                <!-- Tombol -->
                <div class="flex justify-end gap-3 mt-8">
                    <a href="#" class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition"> Batal </a>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition"> Ajukan Izin </button>
                </div>
            </form>
        </div>
    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const leaveType = document.getElementById('leave_type');
        const otherLeaveType = document.getElementById('other_leave_type');

        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        const totalDays = document.getElementById('total_days');

        const medicalContainer = document.getElementById('medical_attachment_container');
        const medicalAttachment = document.getElementById('medical_attachment');

        leaveType.addEventListener('change', function() {

            const selectedOption = this.options[this.selectedIndex].dataset.name;

            // Jenis lainnya
            if (selectedOption === 'Lainnya') {

                otherLeaveType.disabled = false;
                otherLeaveType.required = true;
                otherLeaveType.classList.remove('bg-gray-100');

            } else {

                otherLeaveType.disabled = true;
                otherLeaveType.required = false;
                otherLeaveType.value = '';
                otherLeaveType.classList.add('bg-gray-100');
            }

            // Lampiran sakit
            if (selectedOption === 'Cuti Sakit') {

                medicalContainer.classList.remove('hidden');
                medicalAttachment.disabled = false;
                medicalAttachment.required = true;

            } else {

                medicalContainer.classList.add('hidden');
                medicalAttachment.disabled = true;
                medicalAttachment.required = false;
                medicalAttachment.value = '';
            }

        });

        // Hitung jumlah hari otomatis
        function calculateDays() {

            if (!startDate.value || !endDate.value) {
                totalDays.value = '';
                return;
            }

            const start = new Date(startDate.value);
            const end = new Date(endDate.value);

            if (end < start) {
                totalDays.value = '';
                return;
            }

            const diffTime = end - start;
            const diffDays = Math.floor(
                diffTime / (1000 * 60 * 60 * 24)
            ) + 1;

            totalDays.value = diffDays;
        }

        startDate.addEventListener('change', calculateDays);
        endDate.addEventListener('change', calculateDays);
    });

    // Digital Signature
    window.addEventListener("load", () => {

        const canvas = document.getElementById("signature-pad");

        if (!canvas) return;

        canvas.width = canvas.offsetWidth;
        canvas.height = 250;

        const signaturePad = new SignaturePad(canvas);

        document
            .getElementById("clear-signature")
            .addEventListener("click", function() {
                signaturePad.clear();
            });

        document.querySelector("form").addEventListener("submit", function(e) {

            if (signaturePad.isEmpty()) {
                e.preventDefault();
                alert("Silakan tanda tangan terlebih dahulu.");
                return;
            }

            document.getElementById("signature").value =
                signaturePad.toDataURL();
        });

    });
</script>

</html>