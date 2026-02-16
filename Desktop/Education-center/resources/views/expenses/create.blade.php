@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-slate-800">Add New Expense</h2>
        <p class="text-sm text-slate-500">Register a new expense record</p>
    </div>

    <a href="{{ route('expenses.index') }}"
       class="px-4 py-2 bg-slate-200 text-slate-800 rounded-lg hover:bg-slate-300 transition">
        ← Back
    </a>
</div>

{{-- Form Card --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 rounded-lg p-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('expenses.store') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Title --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title') }}"
                    placeholder="e.g. Electricity Bill"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5
                           focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                           hover:border-indigo-400 transition">
            </div>

            {{-- Category --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Category</label>
                <select name="category"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5
                           focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                           hover:border-indigo-400 transition">
                    <option value="">Select Category</option>
                    <option value="salary">Salary</option>
                    <option value="rent">Rent</option>
                    <option value="electricity">Electricity</option>
                    <option value="water">Water</option>
                    <option value="internet">Internet</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="stationary">Stationary</option>
                    <option value="other">Other</option>
                </select>
            </div>

            {{-- Amount --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Amount</label>
                <input type="number" name="amount" step="0.01" value="{{ old('amount') }}"
                    placeholder="0.00"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5
                           focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                           hover:border-indigo-400 transition">
            </div>

            {{-- Date --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Expense Date</label>
                <input type="date" name="expense_date" value="{{ old('expense_date') }}"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5
                           focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                           hover:border-indigo-400 transition">
            </div>

        </div>

        {{-- Notes --}}
        <div class="mt-6">
            <label class="block text-sm font-medium text-slate-600 mb-1">Notes</label>
            <textarea name="notes" rows="4"
                placeholder="Additional details about the expense..."
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                       hover:border-indigo-400 transition resize-none">{{ old('notes') }}</textarea>
        </div>

        {{-- Actions --}}
        <div class="mt-8 flex justify-end gap-3">
            <a href="{{ route('expenses.index') }}"
               class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                Cancel
            </a>

            <button type="submit"
                class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white font-medium
                       hover:bg-indigo-700 shadow-sm transition">
                Save Expense
            </button>
        </div>

    </form>
</div>

@endsection
