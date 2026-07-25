@extends('layouts.hrd')

@section('title', 'Al Khair Employees')

@section('page-title', 'Employees Data')

@section('page-description', 'Edit Data Karyawan Al Khair')

@section('content')

<div class="max-w-5xl mx-auto ">

    <div class="bg-white rounded-2xl shadow p-8">

        <h1 class="text-2xl font-bold mb-6">
            Edit Employee
        </h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('employees.update', $employee->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-6">

                {{-- Employee Code --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Employee Code
                    </label>

                    <input
                        type="text"
                        name="employee_code"
                        value="{{ old('employee_code', $employee->employee_code) }}"
                        class="w-full border rounded-xl px-4 py-3">
                </div>

                {{-- Division --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Division
                    </label>

                    <input
                        type="text"
                        name="division"
                        value="{{ old('division', $employee->division) }}"
                        class="w-full border rounded-xl px-4 py-3">
                </div>

                {{-- Base Location --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Base Location
                    </label>

                    <input
                        type="text"
                        name="base_location"
                        value="{{ old('base_location', $employee->base_location) }}"
                        class="w-full border rounded-xl px-4 py-3">
                </div>

                {{-- Phone --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Phone
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone', $employee->phone) }}"
                        class="w-full border rounded-xl px-4 py-3">
                </div>

                {{-- Join Date --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Join Date
                    </label>

                    <input
                        type="date"
                        name="join_date"
                        value="{{ old('join_date', optional($employee->join_date)->format('Y-m-d')) }}"
                        class="w-full border rounded-xl px-4 py-3">
                </div>

                {{-- Birth Date --}}
                <div>
                    <label class="block mb-2 font-medium">
                        Birth Date
                    </label>

                    <input
                        type="date"
                        name="birth_date"
                        value="{{ old('birth_date', optional($employee->birth_date)->format('Y-m-d')) }}"
                        class="w-full border rounded-xl px-4 py-3">
                </div>

            </div>

            {{-- Address --}}
            <div class="mt-6">
                <label class="block mb-2 font-medium">
                    Address
                </label>

                <textarea
                    name="address"
                    rows="4"
                    class="w-full border rounded-xl px-4 py-3">{{ old('address', $employee->address) }}</textarea>
            </div>

            {{-- Current Photo --}}
            <div class="mt-6">

                <label class="block mb-2 font-medium">
                    Current Photo
                </label>

                @if($employee->photo)
                    <img
                        src="{{ asset('storage/'.$employee->photo) }}"
                        class="w-32 h-32 object-cover rounded-xl border">
                @else
                    <div class="text-gray-500">
                        No Photo
                    </div>
                @endif

            </div>

            {{-- Upload New Photo --}}
            <div class="mt-6">

                <label class="block mb-2 font-medium">
                    Upload New Photo
                </label>

                <input
                    type="file"
                    name="photo"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <div class="mt-8 flex gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700">

                    Update Employee
                </button>

                <a href="{{ url()->previous() }}"
                   class="bg-gray-200 px-6 py-3 rounded-xl">

                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection