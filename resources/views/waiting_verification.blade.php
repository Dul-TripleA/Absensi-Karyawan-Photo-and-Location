<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="5">
    <title>Waiting Verification Staff</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="max-w-lg w-full bg-white rounded-2xl shadow-lg p-8 text-center">

        <div class="mb-6">
            <div class="w-20 h-20 mx-auto rounded-full bg-yellow-100 flex items-center justify-center">
                <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z">
                    </path>
                </svg>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-slate-800 mb-3">
            Menunggu Verifikasi HRD
        </h1>

        <p class="text-slate-600 leading-relaxed">
            Data Anda telah berhasil dikirim.
            Akun Anda sedang menunggu verifikasi dari HRD untuk memastikan bahwa Anda merupakan staf aktif perusahaan.
        </p>

        <div class="mt-6 p-4 rounded-xl bg-yellow-50 border border-yellow-200">
            <p class="text-sm text-yellow-800">
                Setelah akun diverifikasi, Anda dapat menggunakan seluruh fitur sistem absensi.
            </p>
        </div>

        <div class="mt-8">
            <form action="" method="POST">
                @csrf
                <button
                    type="submit"
                    class="px-5 py-3 bg-slate-800 text-white rounded-xl hover:bg-slate-900 transition">
                    Logout
                </button>
            </form>
        </div>

    </div>

</body>
<script>
    setTimeout(() => {
        location.reload();
    }, 5000); // refresh tiap 5 detik
</script>

</html>