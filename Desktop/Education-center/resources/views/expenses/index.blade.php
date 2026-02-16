@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-slate-800">Expenses Management</h2>
        <p class="text-sm text-slate-500">Centralized management of all organizational expenses</p>
    </div>

    <a href="{{ route('expenses.create') }}"
       class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow-sm hover:bg-indigo-700 transition">
        + Add New Expense
    </a>
</div>

{{-- Card --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left text-slate-700">
            <thead class="bg-slate-50 text-xs uppercase text-slate-600 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4">#</th>
                    <th class="px-6 py-4">Title</th>
                    <th class="px-6 py-4">Category</th>
                    <th class="px-6 py-4">Amount</th>
                    <th class="px-6 py-4">Expense Date</th>
                    <th class="px-6 py-4">Created By</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($expenses as $expense)
                <tr class="hover:bg-slate-50 transition">

                    {{-- Index --}}
                    <td class="px-6 py-4 font-medium">
                        {{ $loop->iteration }}
                    </td>

                    {{-- Title --}}
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-800">{{ $expense->title }}</p>
                        @if($expense->notes)
                            <p class="text-xs text-slate-400">
                                {{ \Illuminate\Support\Str::limit($expense->notes, 45) }}
                            </p>
                        @endif
                    </td>

                    {{-- Category --}}
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                     bg-indigo-50 text-indigo-700 border border-indigo-100">
                            {{ $expense->category ?? 'General' }}
                        </span>
                    </td>

                    {{-- Amount --}}
                    <td class="px-6 py-4 font-semibold text-red-600">
                        {{ number_format($expense->amount, 2) }} AFN
                    </td>

                    {{-- Date --}}
                    <td class="px-6 py-4 text-slate-600">
                        {{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}
                    </td>

                    {{-- Created By --}}
                    <td class="px-6 py-4 text-slate-600">
                        {{ $expense->user->name ?? 'System' }}
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-4 text-right space-x-3">

                        {{-- Show --}}
                        <a href="{{ route('expenses.show', $expense->id) }}"
                           class="text-slate-600 hover:text-slate-900 font-medium">
                            View
                        </a>

                        {{-- Edit --}}
                        <a href="{{ route('expenses.edit', $expense->id) }}"
                           class="text-indigo-600 hover:text-indigo-800 font-medium">
                            Edit
                        </a>

                        {{-- Delete --}}
                        <form action="{{ route('expenses.destroy', $expense->id) }}" 
                              method="POST" 
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                onclick="return confirm('Are you sure you want to permanently delete this expense record?')"
                                class="text-red-600 hover:text-red-800 font-medium">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                        No expense records found in the system.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
