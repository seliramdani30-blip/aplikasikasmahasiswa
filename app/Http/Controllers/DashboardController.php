<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Transaction;
use App\Services\CashService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly CashService $cashService)
    {
    }

    public function index(): View
    {
        $summary = $this->cashService->getSummary();
        $activePeriodKey = $summary['setting']->active_period_key;

        $recentTransactions = Transaction::with('student')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $unpaidStudents = Student::whereDoesntHave('dues', function ($query) use ($activePeriodKey) {
            $query->where('period_key', $activePeriodKey);
        })
            ->orderBy('name')
            ->limit(6)
            ->get();

        return view('dashboard', [
            'summary' => $summary,
            'recentTransactions' => $recentTransactions,
            'unpaidStudents' => $unpaidStudents,
        ]);
    }
}
