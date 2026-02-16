<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;

class PaymentController extends \Illuminate\Routing\Controller
{
    // لیست همه پرداخت‌ها
    public function index()
    {
        $payments = Payment::with('student')->latest()->get();
        return view('payments.index', compact('payments'));
    }

    // فرم ثبت پرداخت جدید
    public function create()
    {
        $students = Student::all();
        return view('payments.create', compact('students'));
    }

    // ذخیره پرداخت جدید
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|string',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
        ]);

        Payment::create($request->all());

        return redirect()->route('payments.index')->with('success', 'Payment added successfully');
    }

    // مشاهده پرداخت
    public function show(Payment $payment)
    {
        return view('payments.show', compact('payment'));
    }

    // فرم ویرایش
    public function edit(Payment $payment)
    {
        $students = Student::all();
        return view('payments.edit', compact('payment','students'));
    }

    // آپدیت پرداخت
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|string',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
        ]);

        $payment->update($request->all());

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully');
    }

    // حذف پرداخت
    public function destroy(Payment $payment)
    {
        $payment->delete();
        return back()->with('success','Payment deleted successfully');
    }
}
