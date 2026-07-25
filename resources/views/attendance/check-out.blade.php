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

<div class="w-full max-w-md mx-auto my-8 px-4">
    <div class="bg-white/80 backdrop-blur-md rounded-3xl shadow-xl border border-gray-100 p-8">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-red-100 text-red-600 rounded-2xl mb-3 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 9V5.25m0 0L12 9m3.75-3.75L19.5 9M8.25 15v3.75m0 0L12 15m-3.75 3.75L4.5 15" />
                </svg>
            </div>

            <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">
                Check Out Karyawan
            </h1>

            <p class="text-gray-500 text-sm mt-1.5 leading-relaxed">
                Ambil foto selfie, aktifkan lokasi GPS, dan isi laporan pekerjaan harian sebelum melakukan check out.
            </p>
        </div>

        <form action="{{ route('attendance.checkout.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            {{-- FOTO SELFIE --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2 tracking-wide">
                    Foto Selfie Check Out
                </label>

                <div class="relative border-2 border-dashed border-gray-300 rounded-2xl p-3 bg-gray-50/50">
                    <div class="relative overflow-hidden rounded-xl aspect-video bg-slate-900 flex items-center justify-center">
                        <video id="camera" autoplay playsinline class="w-full h-full object-cover"></video>
                        <img id="preview"
                            class="hidden absolute inset-0 w-full h-full object-cover">
                    </div>

                    <canvas id="canvas" class="hidden"></canvas>

                    <input type="hidden"
                        name="photo"
                        id="photo">

                    <button type="button"
                        onclick="capturePhoto()"
                        id="btn-photo"
                        class="mt-3 w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl">

                        Ambil Foto
                    </button>
                </div>
            </div>

            {{-- GPS --}}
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

            {{-- DAILY REPORT --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2 tracking-wide">
                    Daily Report
                    <span class="text-red-500">*</span>
                </label>

                <textarea
                    name="daily_report"
                    id="daily_report"
                    rows="6"
                    required
                    class="w-full border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Tuliskan pekerjaan yang telah diselesaikan hari ini..."></textarea>

                <p class="mt-2 text-xs text-gray-500">
                    Pisahkan dengan tanda koma (,). Contoh: Task A (Status), Task B (Status)
                </p>
            </div>

            {{-- CATATAN --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2 tracking-wide">
                    Catatan Tambahan
                </label>

                <textarea
                    name="notes"
                    rows="3"
                    class="w-full border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Catatan tambahan (opsional)"></textarea>
            </div>

            <button type="submit"
                id="submitBtn"
                disabled
                class="w-full bg-slate-200 text-slate-400 py-4 rounded-2xl font-bold cursor-not-allowed">

                Check Out Sekarang
            </button>

        </form>
    </div>
</div>

<script>
    let photoCaptured = false;
    let gpsCaptured = false;

    function checkFormReady() {
        const report = document.getElementById('daily_report').value.trim();
        const btn = document.getElementById('submitBtn');

        if (photoCaptured && gpsCaptured && report !== '') {
            btn.disabled = false;
            btn.classList.remove(
                'bg-slate-200',
                'text-slate-400',
                'cursor-not-allowed'
            );

            btn.classList.add(
                'bg-red-600',
                'hover:bg-red-700',
                'text-white'
            );
        } else {
            btn.disabled = true;
        }
    }

    document
        .getElementById('daily_report')
        .addEventListener('input', checkFormReady);

    navigator.mediaDevices
        .getUserMedia({
            video: {
                facingMode: "user"
            }
        })
        .then(stream => {
            document.getElementById('camera').srcObject = stream;
        });

    function capturePhoto() {
        const video = document.getElementById('camera');
        const canvas = document.getElementById('canvas');
        const preview = document.getElementById('preview');

        // Kompres ukuran gambar
        const maxWidth = 640;
        const maxHeight = 480;

        canvas.width = maxWidth;
        canvas.height = maxHeight;

        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, maxWidth, maxHeight);

        // Quality 60%
        const image = canvas.toDataURL('image/jpeg', 0.6);

        document.getElementById('photo').value = image;

        preview.src = image;
        preview.classList.remove('hidden');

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
</script>

</body>

</html>