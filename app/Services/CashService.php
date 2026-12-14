<?php

namespace App\Services;

use App\Models\CashSetting;
use App\Models\Student;
use App\Models\StudentDue;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CashService
{
    public function getSummary(): array
    {
        $setting = CashSetting::current();

        $totalIncome = (int) Transaction::where('type', 'income')->sum('amount');
        $totalExpense = (int) Transaction::where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $totalStudents = Student::count();
        $paidStudentsCount = StudentDue::where('period_key', $setting->active_period_key)->count();

        return [
            'setting' => $setting,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'totalStudents' => $totalStudents,
            'paidStudentsCount' => $paidStudentsCount,
        ];
    }

    public function getAvailableBalance(): int
    {
        $totalIncome = (int) Transaction::where('type', 'income')->sum('amount');
        $totalExpense = (int) Transaction::where('type', 'expense')->sum('amount');

        return $totalIncome - $totalExpense;
    }

    public function recordTransaction(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            if ($data['type'] === 'expense') {
                $balance = $this->getAvailableBalance();
                if ((int) $data['amount'] > $balance) {
                    $formattedBalance = 'Rp ' . number_format($balance, 0, ',', '.');
                    throw ValidationException::withMessages([
                        'amount' => "Pengeluaran melebihi saldo kas tersedia. Saldo saat ini: {$formattedBalance}.",
                    ]);
                }
            }

            return Transaction::create([
                'type' => $data['type'],
                'amount' => (int) $data['amount'],
                'category' => $data['category'],
                'transaction_date' => $data['transaction_date'],
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function toggleStudentDue(Student $student): string
    {
        $setting = CashSetting::current();

        return DB::transaction(function () use ($student, $setting) {
            $existing = StudentDue::where('student_id', $student->id)
                ->where('period_key', $setting->active_period_key)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                $transaction = $existing->transaction;
                $existing->delete();
                if ($transaction) {
                    $transaction->delete();
                }

                return 'unpaid';
            }

            $transaction = Transaction::create([
                'type' => 'income',
                'amount' => $setting->default_dues_amount,
                'category' => 'Iuran Wajib',
                'transaction_date' => Carbon::now()->toDateString(),
                'notes' => "Iuran kas {$setting->active_period_label} - {$student->name} ({$student->nim})",
                'student_id' => $student->id,
                'period_key' => $setting->active_period_key,
            ]);

            StudentDue::create([
                'student_id' => $student->id,
                'period_key' => $setting->active_period_key,
                'period_label' => $setting->active_period_label,
                'amount' => $setting->default_dues_amount,
                'transaction_id' => $transaction->id,
                'paid_at' => Carbon::now(),
            ]);

            return 'paid';
        });
    }

    public function deleteTransaction(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            $due = $transaction->studentDue;
            if ($due) {
                $due->delete();
            }

            $transaction->delete();
        });
    }

    public function clearAllTransactions(): int
    {
        return DB::transaction(function () {
            $count = Transaction::count();
            StudentDue::query()->delete();
            Transaction::query()->delete();

            return $count;
        });
    }

    public function clearNonDuesTransactions(): int
    {
        return DB::transaction(function () {
            return Transaction::whereNull('student_id')->delete();
        });
    }

    public static function formatRupiah(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
