<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Transaction;
use App\Services\CashService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function __construct(private readonly CashService $cashService)
    {
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'integer', 'min:100'],
            'category' => ['required', 'string', 'max:100'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'type.required' => 'Tipe transaksi wajib dipilih.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.min' => 'Nominal minimal Rp 100.',
            'category.required' => 'Kategori wajib diisi.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        $transaction = $this->cashService->recordTransaction($validated);
        $label = $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran';

        return back()->with('success', "{$label} sebesar Rp " . number_format($transaction->amount, 0, ',', '.') . " berhasil dicatat.");
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->cashService->deleteTransaction($transaction);

        return back()->with('success', 'Transaksi berhasil dihapus dan saldo/status iuran telah disesuaikan.');
    }

    public function destroyAll(): RedirectResponse
    {
        $deleted = $this->cashService->clearAllTransactions();

        return back()->with('success', "Semua data riwayat transaksi ({$deleted} data) dan rekap iuran berhasil dihapus.");
    }

    public function destroyNonDues(): RedirectResponse
    {
        $deleted = $this->cashService->clearNonDuesTransactions();

        return back()->with('success', "Semua data pemasukan & pengeluaran kas umum ({$deleted} data) berhasil dihapus.");
    }

    public function history(Request $request): View
    {
        $summary = $this->cashService->getSummary();
        $activePeriodKey = $summary['setting']->active_period_key;

        $type = (string) $request->query('type', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = Transaction::with('student')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if (in_array($type, ['income', 'expense'], true)) {
            $query->where('type', $type);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('category', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($sq) use ($search) {
                        $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%");
                    });
            });
        }

        $transactions = $query->get();

        $studentRecaps = Student::with(['dues' => function ($q) {
            $q->orderByDesc('paid_at');
        }])
            ->orderBy('name')
            ->get()
            ->map(function (Student $student) use ($activePeriodKey) {
                return [
                    'student' => $student,
                    'is_paid_active' => $student->dues->contains('period_key', $activePeriodKey),
                    'total_periods' => $student->dues->count(),
                    'total_contributed' => (int) $student->dues->sum('amount'),
                    'last_paid_at' => $student->dues->first()?->paid_at,
                ];
            });

        return view('history.index', [
            'summary' => $summary,
            'transactions' => $transactions,
            'studentRecaps' => $studentRecaps,
            'type' => $type,
            'search' => $search,
        ]);
    }

    public function exportTransactionsCsv(Request $request): StreamedResponse
    {
        $type = (string) $request->query('type', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = Transaction::with('student')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if (in_array($type, ['income', 'expense'], true)) {
            $query->where('type', $type);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('category', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        $transactions = $query->get();
        $filename = 'rekap-kas-mahasiswa-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar karakter terbaca rapi di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tanggal', 'Tipe', 'Kategori', 'Nominal (Rp)', 'Mahasiswa', 'Catatan']);

            foreach ($transactions as $tx) {
                fputcsv($handle, [
                    $tx->transaction_date->format('Y-m-d'),
                    $tx->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                    $tx->category,
                    $tx->amount,
                    $tx->student ? "{$tx->student->name} ({$tx->student->nim})" : '-',
                    $tx->notes ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportDuesCsv(): StreamedResponse
    {
        $summary = $this->cashService->getSummary();
        $setting = $summary['setting'];
        $activePeriodKey = $setting->active_period_key;

        $students = Student::with('dues')->orderBy('name')->get();
        $filename = 'status-iuran-mahasiswa-' . $activePeriodKey . '.csv';

        return response()->streamDownload(function () use ($students, $setting, $activePeriodKey) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'NIM',
                'Nama Mahasiswa',
                "Status ({$setting->active_period_label})",
                'Jumlah Periode Lunas',
                'Total Kontribusi (Rp)',
            ]);

            foreach ($students as $student) {
                $isPaid = $student->dues->contains('period_key', $activePeriodKey);
                fputcsv($handle, [
                    $student->nim,
                    $student->name,
                    $isPaid ? 'Lunas' : 'Belum Lunas',
                    $student->dues->count(),
                    (int) $student->dues->sum('amount'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
