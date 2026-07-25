<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check In Karyawan</title>
        <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animasi tambahan untuk preview foto */
        @keyframes fadeIn {
            /*#camera,*/
            /*#preview {*/
            /*    transform: scaleX(1);*/
            /*}*/
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out forwards;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-gray-100 to-blue-50 min-h-screen flex items-center justify-center font-sans antialiased">

    <div class="w-full max-w-md mx-auto my-8 px-4">
        <div class="bg-white/80 backdrop-blur-md rounded-3xl shadow-xl border border-gray-100 p-8">

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl mb-3 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">Check In Karyawan</h1>
                <p class="text-gray-500 text-sm mt-1.5 leading-relaxed">
                    Ambil foto selfie dan aktifkan lokasi GPS Anda untuk melakukan presensi hari ini.
                </p>
            </div>

            <form id="checkinForm" action="{{ route('attendance.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 tracking-wide">
                        Foto Selfie
                    </label>

                    <div class="relative border-2 border-dashed border-gray-300 rounded-2xl p-3 bg-gray-50/50 transition-all hover:border-blue-400">
                        <div class="relative overflow-hidden rounded-xl aspect-video bg-slate-900 shadow-inner flex items-center justify-center">
                            <video id="camera" autoplay playsinline class="w-full h-full object-cover"></video>
                            <img id="preview" class="hidden absolute inset-0 w-full h-full object-cover z-10 animate-fade-in">
                        </div>

                        <canvas id="canvas" class="hidden"></canvas>
                        <input type="hidden" name="photo" id="photo">

                        <button type="button" onclick="capturePhoto()" id="btn-photo"
                            class="mt-3 w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-xl shadow-md shadow-blue-200 transition-all active:scale-[0.98]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                            </svg>
                            <span>Ambil Foto</span>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 tracking-wide">
                        Lokasi GPS & Kota
                    </label>

                    <div class="bg-slate-50 border border-gray-200 rounded-2xl p-4 transition-all">
                        <div class="flex items-start gap-3">
                            <div id="loc-icon" class="mt-0.5 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 animate-bounce">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1115 0z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p id="location-status" class="text-sm font-medium text-gray-500 leading-relaxed">
                                    Lokasi belum terdeteksi. Silakan klik tombol di bawah.
                                </p>
                            </div>
                        </div>

                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                        <input type="hidden" name="city_name" id="city_name">

                        <button type="button" onclick="getLocation()" id="btn-location"
                            class="mt-4 w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 px-4 rounded-xl shadow-md shadow-emerald-200 transition-all active:scale-[0.98]">
                            Dapatkan Lokasi Saya
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 tracking-wide">
                        Tipe Kerja <span class="text-red-500">*</span>
                    </label>

                    <select name="work_type_id" id="work_type"
                        class="w-full border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
                        required>
                        <option value="">Pilih Tipe Kerja</option>
                        @foreach($workTypes as $workType)
                        <option value="{{ $workType->id }}">
                            {{ $workType->work_type }}
                        </option>
                        @endforeach
                    </select>

                    <p class="mt-2 text-xs text-gray-500">
                        Pilih lokasi atau metode kerja Anda hari ini.
                    </p>
                </div>


                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 tracking-wide">
                        To Do
                    </label>
                    <textarea name="to_do" rows="3"
                        class="w-full border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 placeholder-gray-400 resize-none transition-all"
                        placeholder="Tambahkan apa yang akan Anda kerjakan hari ini.." required></textarea>
                        <p class="mt-2 text-xs text-gray-500">
                        Pisahkan dengan tanda koma (,)
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 tracking-wide">
                        Catatan <span class="text-gray-400 font-normal">(Opsional)</span>
                    </label>
                    <textarea name="notes" rows="3"
                        class="w-full border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 placeholder-gray-400 resize-none transition-all"
                        placeholder="Tambahkan keterangan jika Anda sedang bekerja di luar kantor/emergency.."></textarea>
                </div>

                
                @if($isLate)
                <div class="mb-4 rounded-lg border border-yellow-400 bg-yellow-100 p-4">
                    <div class="font-semibold text-yellow-800">
                        ⚠️ Anda terlambat melakukan Check In.
                    </div>

                    <div class="text-sm text-yellow-700 mt-1">
                        Jam Check In normal adalah pukul 08:30 - 10:30 WIB.
                        Silakan lanjutkan proses Check In.
                    </div>
                </div>
                @endif

                <button type="submit" id="submitBtn" disabled
                    class="w-full bg-slate-200 text-slate-400 py-4 rounded-2xl font-bold tracking-wide transition-all duration-300 cursor-not-allowed shadow-inner">
                    Check In Sekarang
                </button

            </form>
        </div>
    </div>

    <script>
        let photoCaptured = false;
        let gpsCaptured = false;

        function checkFormReady() {
            const btn = document.getElementById('submitBtn');
            if (photoCaptured && gpsCaptured) {
                btn.disabled = false;
                btn.classList.remove('bg-slate-200', 'text-slate-400', 'cursor-not-allowed', 'shadow-inner');
                btn.classList.add('bg-gradient-to-r', 'from-blue-600', 'to-indigo-600', 'hover:from-blue-700', 'hover:to-indigo-700', 'text-white', 'shadow-lg', 'shadow-blue-200', 'active:scale-[0.99]');
            }
        }

        // Aktifkan Kamera Browser
        navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: "user"
                }
            })
            .then(stream => {
                document.getElementById('camera').srcObject = stream;
            })
            .catch(err => {
                alert("Kamera tidak dapat diakses atau izin ditolak.");
            });

        // Logika Ambil Foto
        function capturePhoto() {
            const video = document.getElementById('camera');
            const canvas = document.getElementById('canvas');
            const preview = document.getElementById('preview');
            const btnPhoto = document.getElementById('btn-photo');

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            const ctx = canvas.getContext('2d');
                // TANPA mirror
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            const imageData = canvas.toDataURL('image/jpeg');
            document.getElementById('photo').value = imageData;

            preview.src = imageData;
            preview.classList.remove('hidden');

            // Update UI Button setelah jepret foto
            btnPhoto.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                <span>Foto Ulang</span>
            `;
            btnPhoto.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            btnPhoto.classList.add('bg-gray-600', 'hover:bg-gray-700');

            photoCaptured = true;
            checkFormReady();
        }

        // Logika Ambil GPS & Reverse Geocoding Kota
        function getLocation() {
            const statusText = document.getElementById('location-status');
            const locIcon = document.getElementById('loc-icon');
            const btnLoc = document.getElementById('btn-location');

            if (!navigator.geolocation) {
                alert("Fitur GPS tidak didukung oleh browser Anda.");
                return;
            }

            statusText.innerText = "Mendeteksi koordinat dan mencari nama wilayah...";

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;

                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lon;

                    // Menggunakan OpenStreetMap Nominatim API secara gratis
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`)
                        .then(response => response.json())
                        .then(data => {
                            const address = data.address;
                            const kotaAtauKab = address.city || address.municipality || address.county || "Daerah Tidak Diketahui";
                            const kecamatan = address.suburb || address.district || "";
                            const provinsi = address.state || "";

                            const namaLokasiLengkap = kecamatan ? `${kecamatan}, ${kotaAtauKab}` : kotaAtauKab;

                            // Masukkan nama kota asli ke input hidden
                            document.getElementById('city_name').value = `${namaLokasiLengkap}, ${provinsi}`;

                            // Update UI Wilayah
                            locIcon.classList.remove('text-gray-400');
                            locIcon.classList.add('text-emerald-500');

                            statusText.innerHTML = `
                                <span class="text-emerald-600 font-bold block text-sm">Lokasi Terdeteksi</span>
                                <span class="text-gray-800 font-semibold block text-base mt-0.5">${namaLokasiLengkap}</span>
                                <span class="text-gray-400 text-xs block mt-1">${provinsi} (${lat.toFixed(4)}, ${lon.toFixed(4)})</span>
                            `;

                            btnLoc.innerHTML = `<span>Perbarui Lokasi</span>`;
                            btnLoc.classList.remove('bg-emerald-600', 'hover:bg-emerald-700');
                            btnLoc.classList.add('bg-gray-600', 'hover:bg-gray-700');

                            gpsCaptured = true;
                            checkFormReady();
                        })
                        .catch(error => {
                            console.error("Geocoding Error: ", error);
                            // Fallback jika API bermasalah, koordinat tetap masuk agar absen tidak terganggu
                            statusText.innerHTML = `
                                <span class="text-emerald-600 font-bold block">Lokasi Didapat (Nama daerah gagal dimuat)</span>
                                <span class="text-gray-600 text-xs">Lat: ${lat} | Lon: ${lon}</span>
                            `;
                            gpsCaptured = true;
                            checkFormReady();
                        });
                },
                function(error) {
                    alert("Gagal mendeteksi lokasi. Pastikan izin lokasi aktif.");
                    statusText.innerText = "Gagal mengambil lokasi.";
                }, {
                    enableHighAccuracy: true
                }
            );
        }
        
        document.getElementById('checkinForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
        
            btn.disabled = true;
            btn.innerHTML = `
                <svg class="animate-spin h-5 w-5 inline-block mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                    </path>
                </svg>
                Wait for Process...
            `;
        });
    </script>
</body>

</html>