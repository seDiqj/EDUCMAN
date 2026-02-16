<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\Payment;
use App\Models\Expense;

class ReportController extends Controller
{
    /**
     * Display the financial dashboard.
     */
    public function index()
    {
        // =============================
        // Basic Statistics
        // =============================
        $totalStudents = Student::count();
        $totalClasses  = ClassRoom::count();

        // =============================
        // Income
        // =============================
        $incomeToday = Payment::whereDate('payment_date', now())
                              ->sum('amount');

        $monthlyIncome = Payment::whereYear('payment_date', now()->year)
                                ->whereMonth('payment_date', now()->month)
                                ->sum('amount');

        $totalIncome = Payment::sum('amount');

        // =============================
        // Expenses
        // =============================
        $expenseToday = Expense::whereDate('expense_date', now())
                               ->sum('amount');

        $monthlyExpenses = Expense::whereYear('expense_date', now()->year)
                                  ->whereMonth('expense_date', now()->month)
                                  ->sum('amount');

        $totalExpenses = Expense::sum('amount');

        // =============================
        // Net Calculations
        // =============================
        $netMonthly = $monthlyIncome - $monthlyExpenses;
        $netTotal   = $totalIncome - $totalExpenses;

        // =============================
        // Latest Activities (Unified Timeline)
        // =============================

        $latestPayments = Payment::with('student')
                                ->latest('payment_date')
                                ->take(5)
                                ->get();

        $latestExpenses = Expense::latest('expense_date')
                                ->take(5)
                                ->get();

        $latestActivities = collect();

        // Add payments
        foreach ($latestPayments as $payment) {
            $latestActivities->push([
                'type'   => 'income',
                'title'  => 'Payment from ' . ($payment->student->name ?? 'Unknown Student'),
                'amount' => $payment->amount,
                'date'   => $payment->payment_date,
                'created_at' => $payment->payment_date,
            ]);
        }

        // Add expenses
        foreach ($latestExpenses as $expense) {
            $latestActivities->push([
                'type'   => 'expense',
                'title'  => 'Expense: ' . $expense->title,
                'amount' => $expense->amount,
                'date'   => $expense->expense_date,
                'created_at' => $expense->expense_date,
            ]);
        }

        // Sort by date (latest first) and take 10
        $latestActivities = $latestActivities
                            ->sortByDesc('created_at')
                            ->take(10)
                            ->values();

        return view('reports.index', compact(
            'totalStudents',
            'totalClasses',

            'incomeToday',
            'expenseToday',

            'monthlyIncome',
            'monthlyExpenses',

            'netMonthly',
            'netTotal',

            'latestActivities'
        ));
    }
}
