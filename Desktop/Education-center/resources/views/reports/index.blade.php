@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Report</h1>
        <p class="text-gray-500 mt-1">Overview of students, income and expenses</p>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

        {{-- Total Students --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Students</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalStudents ?? 0 }}
                    </h2>
                </div>
                <div class="bg-blue-100 p-4 rounded-full">
                    🎓
                </div>
            </div>
        </div>

        {{-- Total Classes --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Classes</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $totalClasses ?? 0 }}
                    </h2>
                </div>
                <div class="bg-purple-100 p-4 rounded-full">
                    📚
                </div>
            </div>
        </div>

        {{-- Income Today --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Income Today</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-2">
                        {{ number_format($incomeToday ?? 0) }} AFN
                    </h2>
                </div>
                <div class="bg-green-100 p-4 rounded-full">
                    💰
                </div>
            </div>
        </div>

        {{-- Expense Today --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Expense Today</p>
                    <h2 class="text-3xl font-bold text-red-600 mt-2">
                        {{ number_format($expenseToday ?? 0) }} AFN
                    </h2>
                </div>
                <div class="bg-red-100 p-4 rounded-full">
                    💳
                </div>
            </div>
        </div>

    </div>

    {{-- Monthly Summary --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-12">

        {{-- Monthly Income --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <p class="text-gray-500 text-sm">Monthly Income</p>
            <h2 class="text-3xl font-bold text-green-600 mt-3">
                {{ number_format($monthlyIncome ?? 0) }} AFN
            </h2>
        </div>

        {{-- Monthly Expenses --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <p class="text-gray-500 text-sm">Monthly Expenses</p>
            <h2 class="text-3xl font-bold text-red-600 mt-3">
                {{ number_format($monthlyExpenses ?? 0) }} AFN
            </h2>
        </div>

        {{-- Net Monthly --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <p class="text-gray-500 text-sm">Net This Month</p>
            <h2 class="text-3xl font-bold mt-3 
                {{ ($netMonthly ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ number_format($netMonthly ?? 0) }} AFN
            </h2>
        </div>

        {{-- Net Total --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <p class="text-gray-500 text-sm">Net Total</p>
            <h2 class="text-3xl font-bold mt-3 
                {{ ($netTotal ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ number_format($netTotal ?? 0) }} AFN
            </h2>
        </div>

    </div>

    {{-- Latest Activity --}}
    <div class="bg-white rounded-3xl shadow-lg p-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">
            Latest Activity
        </h2>

        <div class="space-y-4">

            @forelse($latestActivities ?? [] as $activity)
                <div class="flex items-center justify-between bg-gray-50 p-4 rounded-2xl">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 flex items-center justify-center rounded-full
                            {{ $activity['type'] == 'income' ? 'bg-green-100' : 'bg-red-100' }}">
                            
                            {{ $activity['type'] == 'income' ? '💰' : '💳' }}
                        </div>

                        <div>
                            <p class="text-gray-800 font-medium">
                                {{ $activity['title'] }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $activity['date'] }}
                            </p>
                        </div>
                    </div>

                    <div class="font-bold
                        {{ $activity['type'] == 'income' ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($activity['amount']) }} AFN
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No recent activity available.</p>
            @endforelse

        </div>
    </div>

</div>
@endsection
