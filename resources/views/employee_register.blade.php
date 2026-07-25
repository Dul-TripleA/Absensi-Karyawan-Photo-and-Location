<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center py-10 px-4">
        <div class="w-full max-w-xl">

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-blue-600 px-6 py-5">
                    <h1 class="text-2xl font-bold text-white">
                        Lengkapi Data Karyawan
                    </h1>
                    <p class="text-blue-100 text-sm mt-1">
                        Silakan lengkapi data karyawan sebelum menggunakan aplikasi absensi.
                    </p>
                </div>
                
                @error('photo')
                    <div class="alert alert-danger">
                        {{ $message }}
                    </div>
                @enderror

                <form action="{{ route('employee.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf

                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Karyawan
                        </label>
                        <input
                            type="text"
                            value="{{ auth()->user()->name }}"
                            readonly
                            class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-3">
                    </div>


                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>
                        <input
                            type="email"
                            value="{{ auth()->user()->email }}"
                            readonly
                            class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-3">
                    </div>

                    {{-- Employee Code --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Employee Code
                        </label>
                        <input
                            type="text"
                            name="employee_code"
                            value="{{ old('employee_code') }}"
                            placeholder="Contoh: EMP001"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        @error('employee_code')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Division --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Divisi
                        </label>

                        <select
                            name="division_id"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                            <option value="">-- Pilih Divisi --</option>

                            @foreach($divisions as $division)
                            <option
                                value="{{ $division->id }}">
                                {{ $division->division_name }}
                            </option>
                            @endforeach

                        </select>

                        @error('division_id')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- Base Location --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Lokasi Base
                        </label>

                        <input
                            type="text"
                            name="base_location"
                            value="{{ old('base_location') }}"
                            placeholder="Contoh: Jakarta"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        @error('base_location')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- Foto Profile --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Foto Profile
                        </label>
                        <p class="text-xs italic text-gray-500 mt-1">Format: JPEG, PNG, atau JPG. Maksimal: 2 MB</p>

                        <input
                            type="file"
                            name="photo"
                            onchange="previewImage(event)"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 bg-white">


                        @error('photo')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                        @enderror

                        {{-- Preview --}}
                        <div class="mt-4 flex justify-center">
                            <img
                                id="photoPreview"
                                src="{{ asset('images/default-user.png') }}"
                                class="w-32 h-32 rounded-full object-cover border-2 border-gray-300">
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                        Simpan Data Karyawan
                    </button>
                </form>
            </div>

        </div>
    </div>
</body>

<script>
    function previewImage(event) {

        const reader = new FileReader();

        reader.onload = function() {
            document.getElementById('photoPreview').src = reader.result;
        }

        reader.readAsDataURL(event.target.files[0]);

    }
</script>

</html>