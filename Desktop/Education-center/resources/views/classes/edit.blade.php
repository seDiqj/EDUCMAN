@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-xl shadow border border-gray-200">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Edit Class</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('classes.update', $class->id) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-gray-700 mb-1">Class Name</label>
                <input type="text" name="name" value="{{ $class->name }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Teacher</label>
                <input type="text" name="teacher" value="{{ $class->teacher }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Capacity</label>
                <input type="number" name="capacity" value="{{ $class->capacity }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Status</label>
                <select name="status"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
                    <option value="active" {{ $class->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $class->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 mb-1">Students</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 max-h-64 overflow-auto p-2 border border-gray-200 rounded-lg">
                    @foreach($students as $s)
                        <label class="inline-flex items-center space-x-2">
                            <input type="checkbox" name="students[]" value="{{ $s->id }}"
                                   {{ $class->students->contains($s->id) ? 'checked' : '' }}
                                   class="rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                            <span class="text-gray-700">{{ $s->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

        </div>

        <div class="flex justify-end mt-6">
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Update Class
            </button>
        </div>

    </form>
</div>

@endsection
