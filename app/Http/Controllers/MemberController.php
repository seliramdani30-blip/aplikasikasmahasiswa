<?php

namespace App\Http\Controllers;

use App\Models\CashSetting;
use App\Models\Student;
use App\Services\CashService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function __construct(private readonly CashService $cashService)
    {
    }

    public function index(Request $request): View
    {
        $summary = $this->cashService->getSummary();
        $setting = $summary['setting'];
        $activePeriodKey = $setting->active_period_key;

        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', 'all');

        $studentsQuery = Student::query()
            ->with(['dues' => function ($query) use ($activePeriodKey) {
                $query->where('period_key', $activePeriodKey);
            }])
            ->orderBy('name');

        if ($search !== '') {
            $studentsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        if ($status === 'paid') {
            $studentsQuery->whereHas('dues', function ($query) use ($activePeriodKey) {
                $query->where('period_key', $activePeriodKey);
            });
        } elseif ($status === 'unpaid') {
            $studentsQuery->whereDoesntHave('dues', function ($query) use ($activePeriodKey) {
                $query->where('period_key', $activePeriodKey);
            });
        }

        $students = $studentsQuery->get();

        return view('members.index', [
            'summary' => $summary,
            'students' => $students,
            'search' => $search,
            'status' => $status,
            'availableWeeks' => CashSetting::availableWeeks(),
            'isCurrentWeek' => $setting->isCurrentWeek(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'nim' => ['required', 'string', 'max:32', 'unique:students,nim'],
        ], [
            'name.required' => 'Nama mahasiswa wajib diisi.',
            'nim.required' => 'NIM mahasiswa wajib diisi.',
            'nim.unique' => 'NIM tersebut sudah terdaftar di daftar anggota.',
        ]);

        Student::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', "Mahasiswa {$validated['name']} berhasil ditambahkan.");
    }

    public function toggleDue(Student $student): RedirectResponse
    {
        $newStatus = $this->cashService->toggleStudentDue($student);
        $setting = CashSetting::current();

        $message = $newStatus === 'paid'
            ? "Iuran {$student->name} untuk {$setting->active_period_label} ditandai Lunas dan dicatat ke kas."
            : "Status iuran {$student->name} untuk {$setting->active_period_label} diubah menjadi Belum Lunas dan transaksi terkait dihapus.";

        return back()->with('success', $message);
    }

    public function destroy(int|string $student): RedirectResponse
    {
        $record = Student::find($student);

        if (!$record) {
            return redirect()
                ->route('members.index')
                ->with('success', 'Data mahasiswa sudah tidak tersedia atau telah dihapus sebelumnya.');
        }

        $name = $record->name;
        $record->delete();

        return redirect()
            ->route('members.index')
            ->with('success', "Data mahasiswa {$name} berhasil dihapus.");
    }

    public function updatePeriod(Request $request): RedirectResponse
    {
        $setting = CashSetting::current();

        $validated = $request->validate([
            'week_key' => ['nullable', 'regex:/^\d{4}-W\d{2}$/'],
            'default_dues_amount' => ['nullable', 'integer', 'min:1000'],
        ], [
            'week_key.regex' => 'Format minggu yang dipilih tidak valid.',
            'default_dues_amount.min' => 'Nominal iuran minimal Rp 1.000.',
        ]);

        $weekInfo = !empty($validated['week_key'])
            ? CashSetting::weekInfoFromKey($validated['week_key'])
            : CashSetting::weekInfoFromDate(Carbon::now());

        $amount = isset($validated['default_dues_amount'])
            ? (int) $validated['default_dues_amount']
            : $setting->default_dues_amount;

        $setting->update([
            'active_period_type' => 'weekly',
            'active_period_key' => $weekInfo['key'],
            'active_period_label' => $weekInfo['label'],
            'default_dues_amount' => $amount,
        ]);

        return back()->with('success', "Minggu aktif diperbarui ke {$setting->active_period_label} (Iuran Rp " . number_format($setting->default_dues_amount, 0, ',', '.') . ").");
    }

    public function resetToCurrentWeek(): RedirectResponse
    {
        $setting = CashSetting::current();
        $weekInfo = CashSetting::weekInfoFromDate(Carbon::now());

        $setting->update([
            'active_period_type' => 'weekly',
            'active_period_key' => $weekInfo['key'],
            'active_period_label' => $weekInfo['label'],
        ]);

        return back()->with('success', "Kembali ke minggu berjalan: {$setting->active_period_label}.");
    }
}
