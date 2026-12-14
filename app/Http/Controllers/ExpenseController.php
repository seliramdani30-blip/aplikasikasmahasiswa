<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\CashService;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function __construct(private readonly CashService $cashService)
    {
    }

    public function index(): View
    {
        $summary = $this->cashService->getSummary();

        $transactions = Transaction::whereNull('student_id')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $otherIncomeTotal = (int) Transaction::whereNull('student_id')
            ->where('type', 'income')
            ->sum('amount');

        return view('expenses.index', [
            'summary' => $summary,
            'transactions' => $transactions,
            'otherIncomeTotal' => $otherIncomeTotal,
        ]);
    }
}
