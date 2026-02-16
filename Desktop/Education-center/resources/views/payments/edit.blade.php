@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-xl shadow border border-gray-200">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Edit Payment</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('payments.update', $payment->id) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-gray-700 mb-1">Student</label>
                <select name="student_id" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
                    <option value="">Select Student</option>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}" {{ $s->id == $payment->student_id ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Payment Type</label>
                <input type="text" name="type" value="{{ $payment->type }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Amount</label>
                <input type="number" name="amount" value="{{ $payment->amount }}" step="0.01"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Payment Date</label>
                <input type="date" name="payment_date" value="{{ $payment->payment_date }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 mb-1">Notes</label>
                <textarea name="notes"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:border-blue-400 transition">{{ $payment->notes }}</textarea>
            </div>

        </div>

        <div class="flex justify-end mt-6">
            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Update Payment
            </button>
        </div>

    </form>
</div>

@endsection
