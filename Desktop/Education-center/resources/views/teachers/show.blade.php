@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-gray-800">Teacher Profile</h2>
        <p class="text-sm text-gray-500">Detailed information about the teacher</p>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('teachers.edit',$teacher->id) }}" 
           class="px-4 py-2 bg-yellow-500 text-white rounded-lg shadow hover:bg-yellow-600 transition">
            ✏ Edit
        </a>

        <a href="{{ route('teachers.index') }}" 
           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
            ← Back
        </a>
    </div>
</div>

{{-- Profile Card --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

    {{-- Top Section --}}
    <div class="flex flex-col md:flex-row gap-6 items-center md:items-start">

        {{-- Avatar --}}
        <div class="w-28 h-28 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-4xl font-bold">
            {{ strtoupper(substr($teacher->name,0,1)) }}
        </div>

        {{-- Main Info --}}
        <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <p class="text-xs text-gray-500">Full Name</p>
                <p class="font-semibold text-gray-800">{{ $teacher->name }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Email</p>
                <p class="font-semibold text-gray-800">{{ $teacher->email }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Phone</p>
                <p class="font-semibold text-gray-800">{{ $teacher->phone }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Gender</p>
                <p class="font-semibold text-gray-800 capitalize">{{ $teacher->gender }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Status</p>
                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                    {{ $teacher->status == 'active' 
                        ? 'bg-green-100 text-green-700' 
                        : 'bg-red-100 text-red-700' }}">
                    {{ ucfirst($teacher->status) }}
                </span>
            </div>

        </div>
    </div>

    {{-- Divider --}}
    <div class="my-6 border-t"></div>

    {{-- Address Section --}}
    <div>
        <p class="text-xs text-gray-500 mb-1">Address</p>
        <p class="text-gray-800">{{ $teacher->address }}</p>
    </div>

</div>

@endsection
