@extends('layouts.app')

@section('content')

<style>
/* ===== Official Clean UI for Payment Form ===== */
.page-wrapper{
    max-width: 800px;
    margin: 40px auto;
    background: #ffffff;
    padding: 35px 40px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    font-family: 'Segoe UI', system-ui, sans-serif;
}

.page-title{
    font-size: 22px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 25px;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 12px;
}

.form-grid{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.form-group{
    display: flex;
    flex-direction: column;
}

.form-group.full{
    grid-column: 1 / 3;
}

.form-group label{
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}

.form-group input,
.form-group select,
.form-group textarea{
    padding: 11px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    background: #ffffff;
    color: #111827;
    transition: all 0.2s ease;
    resize: none;
}

/* Hover */
.form-group input:hover,
.form-group select:hover,
.form-group textarea:hover{
    border-color: #9ca3af;
}

/* Focus */
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
}

/* Button */
.form-actions{
    margin-top: 25px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.submit-btn{
    background: #2563eb;
    color: #ffffff;
    border: none;
    padding: 10px 26px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.submit-btn:hover{
    background: #1d4ed8;
}

.cancel-btn{
    background: #f3f4f6;
    color: #374151;
    border: none;
    padding: 10px 26px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.cancel-btn:hover{
    background: #e5e7eb;
}

.submit-btn:active{
    transform: scale(0.98);
}

/* Responsive */
@media(max-width:768px){
    .form-grid{
        grid-template-columns: 1fr;
    }
    .form-group.full{
        grid-column: 1 / 2;
    }
}
</style>

<div class="page-wrapper">

    <div class="page-title">Add Payment</div>

    @if ($errors->any())
        <div style="color:red; margin-bottom:15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('payments.store') }}">
        @csrf

        <div class="form-grid">

            <div class="form-group full">
                <label>Select Student</label>
                <select name="student_id" required>
                    <option value="">Select Student</option>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Payment Type</label>
                <input name="type" placeholder="Tuition" value="{{ old('type','Tuition') }}">
            </div>

            <div class="form-group">
                <label>Amount</label>
                <input type="number" name="amount" placeholder="Amount" step="0.01" value="{{ old('amount') }}">
            </div>

            <div class="form-group">
                <label>Payment Date</label>
                <input type="date" name="payment_date" value="{{ old('payment_date') }}">
            </div>

            <div class="form-group full">
                <label>Notes</label>
                <textarea name="notes" placeholder="Optional">{{ old('notes') }}</textarea>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="submit-btn">Save Payment</button>
            <a href="{{ route('payments.index') }}" class="cancel-btn">Cancel</a>
        </div>

    </form>
</div>

@endsection
