@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-semibold text-gray-800">Payment Details</h2>
        <p class="text-sm text-gray-500">Detailed information about the payment</p>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('payments.edit',$payment->id) }}" 
           class="px-4 py-2 bg-yellow-500 text-white rounded-lg shadow hover:bg-yellow-600 transition">
            ✏ Edit
        </a>

        <a href="{{ route('payments.index') }}" 
           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
            ← Back
        </a>
    </div>
</div>

{{-- Payment Card --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

    {{-- Top Section --}}
    <div class="flex flex-col md:flex-row gap-6 items-center md:items-start">

        {{-- Icon Avatar --}}
        <div class="w-28 h-28 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-4xl font-bold">
            $
        </div>

        {{-- Main Info --}}
        <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <p class="text-xs text-gray-500">Student</p>
                <p class="font-semibold text-gray-800">
                    {{ $payment->student->name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Type</p>
                <p class="font-semibold text-gray-800 capitalize">
                    {{ $payment->type }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Amount</p>
                <p class="font-semibold text-gray-800">
                    {{ $payment->amount }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-500">Date</p>
                <p class="font-semibold text-gray-800">
                    {{ $payment->payment_date }}
                </p>
            </div>

        </div>
    </div>

    {{-- Divider --}}
    <div class="my-6 border-t"></div>

    {{-- Notes Section --}}
    <div>
        <p class="text-xs text-gray-500 mb-1">Notes</p>
        <p class="text-gray-800">
            {{ $payment->notes ?? 'No notes available.' }}
        </p>
    </div>

</div>

@endsection
