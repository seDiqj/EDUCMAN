@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-semibold mb-8 text-gray-800">
    Dashboard
</h2>

{{-- ===== Stats Cards ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-4 border border-gray-100">
        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-100 text-blue-600 text-xl">
            🎓
        </div>
        <div>
            <p class="text-gray-500 text-sm">Students</p>
            <p class="text-2xl font-bold text-gray-800">{{ $students }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-4 border border-gray-100">
        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-green-100 text-green-600 text-xl">
            💰
        </div>
        <div>
            <p class="text-gray-500 text-sm">Income Today</p>
            <p class="text-2xl font-bold text-gray-800">${{ number_format($todayIncome, 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-4 border border-gray-100">
        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 text-xl">
            📅
        </div>
        <div>
            <p class="text-gray-500 text-sm">Monthly Income</p>
            <p class="text-2xl font-bold text-gray-800">${{ number_format($monthIncome, 2) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-4 border border-gray-100">
        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-purple-100 text-purple-600 text-xl">
            🧾
        </div>
        <div>
            <p class="text-gray-500 text-sm">Recent Payments</p>
            <p class="text-2xl font-bold text-gray-800">{{ $recentPayments->count() }}</p>
        </div>
    </div>

</div>

{{-- ===== Recent Students ===== --}}
<h3 class="text-xl font-semibold mb-4 text-gray-700">
    Recent Students
</h3>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
@foreach($recentStudents as $student)
    <div class="bg-white rounded-2xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                {{ strtoupper(substr($student->name,0,1)) }}
            </div>
            <div>
                <p class="font-semibold text-gray-800">{{ $student->name }}</p>
                <p class="text-xs text-gray-500">Student</p>
            </div>
        </div>
        <p class="text-sm text-gray-600">📞 {{ $student->phone }}</p>
        <p class="text-sm text-gray-600">✉ {{ $student->email }}</p>
    </div>
@endforeach
</div>

{{-- ===== Recent Payments ===== --}}
<h3 class="text-xl font-semibold mb-4 text-gray-700">
    Recent Payments
</h3>

<div class="space-y-4">
@foreach($recentPayments as $p)
    <div class="bg-white rounded-2xl shadow-sm p-4 border border-gray-100 flex justify-between items-center hover:shadow-md transition">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center text-green-600">
                💳
            </div>
            <div>
                <p class="font-semibold text-gray-800">{{ $p->student->name }}</p>
                <p class="text-sm text-gray-500">{{ ucfirst($p->type) }}</p>
            </div>
        </div>

        <div class="text-right">
            <p class="font-bold text-indigo-600">${{ number_format($p->amount,2) }}</p>
            <p class="text-xs text-gray-400">{{ $p->payment_date }}</p>
        </div>
    </div>
@endforeach
</div>

@endsection
