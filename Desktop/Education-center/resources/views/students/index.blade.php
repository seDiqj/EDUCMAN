@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-semibold text-gray-800">Students</h2>

    <a href="{{ route('students.create') }}" 
       class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition">
        <span class="text-lg">➕</span>
        <span>Add Student</span>
    </a>
</div>

{{-- Search + Filter Bar --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
    <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">

        <div class="flex items-center gap-2 w-full md:w-1/3">
            <input 
                type="text" 
                placeholder="Search student..." 
                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div class="flex items-center gap-3">
            <select class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

    </div>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">

            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="py-4 px-5 text-left">#</th>
                    <th class="py-4 px-5 text-left">Student</th>
                    <th class="py-4 px-5 text-left">Phone</th>
                    <th class="py-4 px-5 text-left">Status</th>
                    <th class="py-4 px-5 text-left">Classes</th> <!-- ✅ ستون کلاس‌ها -->
                    <th class="py-4 px-5 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 text-gray-700">

                @forelse($students as $s)
                <tr class="hover:bg-gray-50 transition">

                    <td class="py-4 px-5">{{ $loop->iteration }}</td>

                    <td class="py-4 px-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                                {{ strtoupper(substr($s->name,0,1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $s->name }}</p>
                                <p class="text-xs text-gray-500">{{ $s->email }}</p>
                            </div>
                        </div>
                    </td>

                    <td class="py-4 px-5">{{ $s->phone }}</td>

                    <td class="py-4 px-5">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                            {{ $s->status == 'active' 
                                ? 'bg-green-100 text-green-700' 
                                : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($s->status) }}
                        </span>
                    </td>

                    <!-- ✅ ستون کلاس‌ها -->
                    <td class="py-4 px-5">
                        @if($s->classes->count())
                            <div class="flex flex-wrap gap-1">
                                @foreach($s->classes as $class)
                                    <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                        {{ $class->name }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-gray-400 text-xs">No Class</span>
                        @endif
                    </td>

                    <td class="py-4 px-5">
                        <div class="flex justify-end items-center gap-4 text-sm font-medium">

                            <a href="{{ route('students.show',$s->id) }}" 
                               class="text-blue-600 hover:text-blue-800 transition">
                                View
                            </a>

                            <a href="{{ route('students.edit',$s->id) }}" 
                               class="text-yellow-600 hover:text-yellow-800 transition">
                                Edit
                            </a>

                            <form action="{{ route('students.destroy',$s->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="text-red-600 hover:text-red-800 transition"
                                    onclick="return confirm('Are you sure you want to delete this student?')">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-10 text-gray-500">
                        No students found.
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection
