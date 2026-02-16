@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-gray-800">Class Details</h2>
        <p class="text-sm text-gray-500">Detailed information about the class</p>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('classes.edit',$class->id) }}" 
           class="px-4 py-2 bg-yellow-500 text-white rounded-lg shadow hover:bg-yellow-600 transition">
            ✏ Edit
        </a>

        <a href="{{ route('classes.index') }}" 
           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
            ← Back
        </a>
    </div>
</div>

{{-- Class Card --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

    {{-- Top Section --}}
    <div class="flex flex-col md:flex-row gap-6 items-center md:items-start">

        {{-- Avatar/Icon --}}
        <div class="w-28 h-28 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-4xl font-bold">
            {{ strtoupper(substr($class->name,0,1)) }}
        </div>

        {{-- Main Info --}}
        <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <p class="text-xs text-gray-500">Class Name</p>
                <p class="font-semibold text-gray-800">{{ $class->name }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Teacher</p>
                <p class="font-semibold text-gray-800">{{ $class->teacher }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Capacity</p>
                <p class="font-semibold text-gray-800">{{ $class->capacity }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Status</p>
                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                    {{ $class->status == 'active' 
                        ? 'bg-green-100 text-green-700' 
                        : 'bg-red-100 text-red-700' }}">
                    {{ ucfirst($class->status) }}
                </span>
            </div>

        </div>
    </div>

    {{-- Divider --}}
    <div class="my-6 border-t"></div>

    {{-- Students Section --}}
    <div>
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Students in this Class
        </h3>

        <div class="space-y-3">
            @forelse($class->students as $s)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                    <div>
                        <p class="font-medium text-gray-800">{{ $s->name }}</p>
                        <p class="text-sm text-gray-500">{{ $s->phone }}</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-sm">No students enrolled in this class.</p>
            @endforelse
        </div>
    </div>

</div>

@endsection
