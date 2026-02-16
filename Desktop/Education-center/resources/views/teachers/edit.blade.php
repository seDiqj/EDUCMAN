@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-xl shadow border border-gray-200">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Edit Teacher</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-gray-700 mb-1">Name</label>
                <input type="text" name="name" 
                       value="{{ old('name', $teacher->name) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition" required>
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Email</label>
                <input type="email" name="email" 
                       value="{{ old('email', $teacher->email) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" 
                       value="{{ old('phone', $teacher->phone) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Gender</label>
                <select name="gender" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
                    <option value="">Select Gender</option>
                    <option value="male" {{ old('gender', $teacher->gender) == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $teacher->gender) == 'female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 mb-1">Address</label>
                <textarea name="address" 
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">{{ old('address', $teacher->address) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 mb-1">Status</label>
                <select name="status" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
                    <option value="active" {{ old('status', $teacher->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $teacher->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Update Teacher
            </button>
        </div>
    </form>
</div>

@endsection
