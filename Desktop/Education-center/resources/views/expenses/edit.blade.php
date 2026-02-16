@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-slate-800">Edit Expense</h2>
        <p class="text-sm text-slate-500">Update expense information</p>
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

    <form method="POST" action="{{ route('expenses.update', $expense->id) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Title --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Title</label>
                <input type="text" name="title"
                    value="{{ old('title', $expense->title) }}"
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
                    @php
                        $categories = ['salary','rent','electricity','water','internet','maintenance','stationary','other'];
                    @endphp
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category',$expense->category)==$cat?'selected':'' }}>
                            {{ ucfirst($cat) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Amount --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Amount</label>
                <input type="number" name="amount" step="0.01"
                    value="{{ old('amount', $expense->amount) }}"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5
                           focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                           hover:border-indigo-400 transition">
            </div>

            {{-- Date --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Expense Date</label>
                <input type="date" name="expense_date"
                    value="{{ old('expense_date', $expense->expense_date) }}"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5
                           focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                           hover:border-indigo-400 transition">
            </div>

        </div>

        {{-- Notes --}}
        <div class="mt-6">
            <label class="block text-sm font-medium text-slate-600 mb-1">Notes</label>
            <textarea name="notes" rows="4"
                class="w-full rounded-lg border border-slate-300 px-4 py-2.5
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                       hover:border-indigo-400 transition resize-none">{{ old('notes', $expense->notes) }}</textarea>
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
                Update Expense
            </button>
        </div>

    </form>
</div>

@endsection
