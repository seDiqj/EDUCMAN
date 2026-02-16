@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-slate-800">Expense Details</h2>
        <p class="text-sm text-slate-500">View complete expense information</p>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('expenses.edit', $expense->id) }}"
           class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow-sm">
            Edit
        </a>

        <a href="{{ route('expenses.index') }}"
           class="px-4 py-2 bg-slate-200 text-slate-800 rounded-lg hover:bg-slate-300 transition">
            Back
        </a>
    </div>
</div>

{{-- Main Card --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        {{-- Left Section --}}
        <div class="space-y-5">

            {{-- Title --}}
            <div>
                <p class="text-sm text-slate-500">Title</p>
                <p class="text-lg font-semibold text-slate-800">{{ $expense->title }}</p>
            </div>

            {{-- Category --}}
            <div>
                <p class="text-sm text-slate-500">Category</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    bg-indigo-50 text-indigo-700 border border-indigo-100">
                    {{ ucfirst($expense->category) }}
                </span>
            </div>

            {{-- Amount --}}
            <div>
                <p class="text-sm text-slate-500">Amount</p>
                <p class="text-xl font-bold text-red-600">
                    {{ number_format($expense->amount, 2) }} AFN
                </p>
            </div>

        </div>

        {{-- Right Section --}}
        <div class="space-y-5">

            {{-- Expense Date --}}
            <div>
                <p class="text-sm text-slate-500">Expense Date</p>
                <p class="text-lg font-medium text-slate-800">
                    {{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}
                </p>
            </div>

            {{-- Created At --}}
            <div>
                <p class="text-sm text-slate-500">Created At</p>
                <p class="text-lg text-slate-700">
                    {{ \Carbon\Carbon::parse($expense->created_at)->format('d M Y - H:i') }}
                </p>
            </div>

            {{-- Updated At --}}
            <div>
                <p class="text-sm text-slate-500">Last Updated</p>
                <p class="text-lg text-slate-700">
                    {{ \Carbon\Carbon::parse($expense->updated_at)->format('d M Y - H:i') }}
                </p>
            </div>

        </div>

    </div>

    {{-- Divider --}}
    <div class="my-8 border-t border-slate-200"></div>

    {{-- Notes Section --}}
    <div>
        <p class="text-sm text-slate-500 mb-2">Notes</p>
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 min-h-[80px]">
            <p class="text-slate-700 leading-relaxed">
                {{ $expense->notes ?? 'No notes available for this expense.' }}
            </p>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="mt-8 flex justify-end gap-3">

        {{-- Delete --}}
        <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this expense?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="px-5 py-2.5 rounded-lg bg-red-600 text-white font-medium
                       hover:bg-red-700 transition shadow-sm">
                Delete
            </button>
        </form>

        {{-- Edit --}}
        <a href="{{ route('expenses.edit', $expense->id) }}"
           class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-medium
                  hover:bg-indigo-700 transition shadow-sm">
            Edit
        </a>

    </div>

</div>

@endsection
