<?php

namespace Database\Seeders;

use App\Models\CashSetting;
use App\Models\Student;
use App\Models\StudentDue;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'adminkas'],
            [
                'name' => 'Admin Kas',
                'email' => 'adminkas@kasmahasiswa.local',
                'password' => Hash::make('adminkas'),
            ]
        );

        $now = Carbon::now();
        $currentWeek = CashSetting::weekInfoFromDate($now);
        $lastWeek = CashSetting::weekInfoFromDate($now->copy()->subWeek());

        $setting = CashSetting::create([
            'active_period_type' => 'weekly',
            'active_period_key' => $currentWeek['key'],
            'active_period_label' => $currentWeek['label'],
            'default_dues_amount' => 20000,
        ]);

        $studentsData = [
            ['name' => 'Ahmad Fauzan', 'nim' => '240411001'],
            ['name' => 'Aisyah Putri Rahma', 'nim' => '240411002'],
            ['name' => 'Bagas Pratama', 'nim' => '240411003'],
            ['name' => 'Citra Dewi Lestari', 'nim' => '240411004'],
            ['name' => 'Dimas Saputra', 'nim' => '240411005'],
            ['name' => 'Eka Wulandari', 'nim' => '240411006'],
            ['name' => 'Fajar Nugroho', 'nim' => '240411007'],
            ['name' => 'Gita Permata Sari', 'nim' => '240411008'],
            ['name' => 'Hendra Wijaya', 'nim' => '240411009'],
            ['name' => 'Indah Cahyani', 'nim' => '240411010'],
            ['name' => 'Joko Santoso', 'nim' => '240411011'],
            ['name' => 'Kartika Sari', 'nim' => '240411012'],
            ['name' => 'Lukman Hakim', 'nim' => '240411013'],
            ['name' => 'Maya Anggraini', 'nim' => '240411014'],
            ['name' => 'Nanda Kurniawan', 'nim' => '240411015'],
            ['name' => 'Putri Melati', 'nim' => '240411016'],
        ];

        $students = [];
        foreach ($studentsData as $row) {
            $students[] = Student::create($row);
        }

        // Minggu lalu (14 mahasiswa lunas)
        foreach (array_slice($students, 0, 14) as $index => $student) {
            $paidDate = $lastWeek['start']->copy()->addDays($index % 6)->setTime(10, 0);
            $tx = Transaction::create([
                'type' => 'income',
                'amount' => $setting->default_dues_amount,
                'category' => 'Iuran Wajib',
                'transaction_date' => $paidDate->toDateString(),
                'notes' => "Iuran kas {$lastWeek['label']} - {$student->name} ({$student->nim})",
                'student_id' => $student->id,
                'period_key' => $lastWeek['key'],
            ]);

            StudentDue::create([
                'student_id' => $student->id,
                'period_key' => $lastWeek['key'],
                'period_label' => $lastWeek['label'],
                'amount' => $setting->default_dues_amount,
                'transaction_id' => $tx->id,
                'paid_at' => $paidDate,
            ]);
        }

        // Pemasukan lain minggu lalu
        Transaction::create([
            'type' => 'income',
            'amount' => 150000,
            'category' => 'Donasi / Sumbangan',
            'transaction_date' => $lastWeek['start']->copy()->addDays(2)->toDateString(),
            'notes' => 'Sumbangan kas dari dana sisa kepanitiaan seminar kelas',
        ]);

        // Pengeluaran minggu lalu
        Transaction::create([
            'type' => 'expense',
            'amount' => 85000,
            'category' => 'Fotokopi & Modul',
            'transaction_date' => $lastWeek['start']->copy()->addDays(3)->toDateString(),
            'notes' => 'Fotokopi diktat dan lembar soal kuis Struktur Data',
        ]);

        Transaction::create([
            'type' => 'expense',
            'amount' => 45000,
            'category' => 'Alat Tulis Kelas',
            'transaction_date' => $lastWeek['start']->copy()->addDays(4)->toDateString(),
            'notes' => 'Pembelian 4 spidol papan tulis dan 1 penghapus',
        ]);

        // Minggu aktif berjalan (10 mahasiswa sudah lunas)
        foreach (array_slice($students, 0, 10) as $index => $student) {
            $paidDate = $currentWeek['start']->copy()->addDays($index % 5)->setTime(11, 0);
            $tx = Transaction::create([
                'type' => 'income',
                'amount' => $setting->default_dues_amount,
                'category' => 'Iuran Wajib',
                'transaction_date' => $paidDate->toDateString(),
                'notes' => "Iuran kas {$setting->active_period_label} - {$student->name} ({$student->nim})",
                'student_id' => $student->id,
                'period_key' => $setting->active_period_key,
            ]);

            StudentDue::create([
                'student_id' => $student->id,
                'period_key' => $setting->active_period_key,
                'period_label' => $setting->active_period_label,
                'amount' => $setting->default_dues_amount,
                'transaction_id' => $tx->id,
                'paid_at' => $paidDate,
            ]);
        }

        // Pemasukan lain & pengeluaran minggu berjalan
        Transaction::create([
            'type' => 'income',
            'amount' => 120000,
            'category' => 'Usaha Dana / Bazar',
            'transaction_date' => $currentWeek['start']->copy()->addDay()->toDateString(),
            'notes' => 'Keuntungan penjualan stiker angkatan oleh sie dana usaha',
        ]);

        Transaction::create([
            'type' => 'expense',
            'amount' => 135000,
            'category' => 'Konsumsi Rapat',
            'transaction_date' => $currentWeek['start']->copy()->addDays(2)->toDateString(),
            'notes' => 'Snack & air mineral rapat koordinasi UAS dan acara akhir semester',
        ]);

        Transaction::create([
            'type' => 'expense',
            'amount' => 60000,
            'category' => 'Kebersihan & Perlengkapan',
            'transaction_date' => $now->toDateString(),
            'notes' => 'Pembelian tisu kelas, hand sanitizer, dan cairan pembersih',
        ]);
    }
}
