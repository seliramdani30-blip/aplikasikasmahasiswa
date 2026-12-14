<?php

namespace Tests\Feature;

use App\Models\CashSetting;
use App\Models\Student;
use App\Models\StudentDue;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KasMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $user = User::updateOrCreate(
            ['username' => 'adminkas'],
            [
                'name' => 'Admin Kas',
                'email' => 'adminkas@kasmahasiswa.local',
                'password' => Hash::make('adminkas'),
            ]
        );

        $this->actingAs($user);

        return $user;
    }

    public function test_guest_is_redirected_to_login_and_adminkas_can_login_and_logout(): void
    {
        $this->seed();

        $this->get('/anggota')->assertRedirect('/login');
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('Aplikasi Kas Mahasiswa');

        // Password salah
        $this->post('/login', [
            'username' => 'adminkas',
            'password' => 'salah',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();

        // Login valid
        $this->post('/login', [
            'username' => 'adminkas',
            'password' => 'adminkas',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->get('/')->assertStatus(200)->assertSee('Dashboard Kas Mahasiswa');

        // Logout
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Pastikan halaman terlindungi mengirim header anti-cache
        $this->actingAsAdmin();
        $response = $this->get('/');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_all_main_pages_render_successfully(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $this->get('/')->assertStatus(200)->assertSee('Dashboard Kas Mahasiswa')->assertSee('Seli');
        $this->get('/anggota')->assertStatus(200)->assertSee('Daftar Mahasiswa');
        $this->get('/pengeluaran')
            ->assertStatus(200)
            ->assertSee('Pemasukan &amp; Pengeluaran', false)
            ->assertSee('Usaha Dana / Bazar')
            ->assertDontSee('Iuran Wajib');
        $this->get('/riwayat')->assertStatus(200)->assertSee('Riwayat Seluruh Transaksi');
    }

    public function test_can_add_student_and_prevent_duplicate_nim(): void
    {
        $this->actingAsAdmin();

        $this->post('/anggota', [
            'name' => 'Budi Santoso',
            'nim' => '240411999',
        ])->assertRedirect('/anggota');

        $this->assertDatabaseHas('students', [
            'name' => 'Budi Santoso',
            'nim' => '240411999',
        ]);

        $this->post('/anggota', [
            'name' => 'Duplikat NIM',
            'nim' => '240411999',
        ])->assertSessionHasErrors('nim');
    }

    public function test_toggling_student_due_creates_and_removes_transaction_without_duplication(): void
    {
        $this->actingAsAdmin();
        $setting = CashSetting::current();
        $student = Student::create([
            'name' => 'Siti Aminah',
            'nim' => '240411888',
        ]);

        // Tandai Lunas
        $this->post("/anggota/{$student->id}/toggle-iuran")->assertRedirect();

        $this->assertDatabaseCount('student_dues', 1);
        $this->assertDatabaseHas('transactions', [
            'type' => 'income',
            'student_id' => $student->id,
            'period_key' => $setting->active_period_key,
            'amount' => $setting->default_dues_amount,
        ]);

        // Toggle lagi -> menjadi Belum Lunas & transaksi dihapus
        $this->post("/anggota/{$student->id}/toggle-iuran")->assertRedirect();

        $this->assertDatabaseCount('student_dues', 0);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_expense_cannot_exceed_available_balance(): void
    {
        $this->actingAsAdmin();

        $this->post('/transaksi', [
            'type' => 'income',
            'amount' => 50000,
            'category' => 'Donasi',
            'transaction_date' => '2026-12-13',
            'notes' => 'Dana awal',
        ])->assertRedirect();

        // Pengeluaran melebihi saldo (75.000 > 50.000)
        $this->post('/transaksi', [
            'type' => 'expense',
            'amount' => 75000,
            'category' => 'Konsumsi',
            'transaction_date' => '2026-12-13',
            'notes' => 'Rapat',
        ])->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('transactions', 1);

        // Pengeluaran valid (30.000 <= 50.000)
        $this->post('/transaksi', [
            'type' => 'expense',
            'amount' => 30000,
            'category' => 'Konsumsi',
            'transaction_date' => '2026-12-13',
            'notes' => 'Rapat',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('transactions', 2);
    }

    public function test_deleting_due_transaction_resets_student_due_status(): void
    {
        $this->actingAsAdmin();
        CashSetting::current();
        $student = Student::create([
            'name' => 'Andi Wijaya',
            'nim' => '240411777',
        ]);

        $this->post("/anggota/{$student->id}/toggle-iuran");
        $tx = Transaction::firstOrFail();
        $this->assertSame(1, StudentDue::count());

        $this->delete("/transaksi/{$tx->id}")->assertRedirect();

        $this->assertSame(0, Transaction::count());
        $this->assertSame(0, StudentDue::count());
    }

    public function test_csv_exports_return_valid_csv_responses(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $cashResponse = $this->get('/riwayat/ekspor-kas');
        $cashResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $cashResponse->headers->get('content-type'));

        $duesResponse = $this->get('/riwayat/ekspor-iuran');
        $duesResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $duesResponse->headers->get('content-type'));
    }

    public function test_weekly_period_selection_and_reset_to_current_week(): void
    {
        $this->actingAsAdmin();
        $setting = CashSetting::current();
        $this->assertSame('weekly', $setting->active_period_type);

        $student = Student::create([
            'name' => 'Rina Kartika',
            'nim' => '240411555',
        ]);

        // Bayar di minggu berjalan
        $this->post("/anggota/{$student->id}/toggle-iuran");
        $this->get('/')->assertSee('1 / 1 Siswa');

        // Pindah ke minggu lalu -> di minggu lalu siswa ini Belum Lunas (0 / 1 Siswa)
        $lastWeekKey = now()->subWeek()->format('o-\WW');
        $this->post('/anggota/periode', ['week_key' => $lastWeekKey])->assertRedirect();
        $this->get('/')->assertSee('0 / 1 Siswa');

        // Kembali ke minggu berjalan -> status Lunas kembali terbaca (1 / 1 Siswa)
        $this->post('/anggota/periode/minggu-berjalan')->assertRedirect();
        $this->get('/')->assertSee('1 / 1 Siswa');
    }

    public function test_can_delete_student_without_not_found_error(): void
    {
        $this->actingAsAdmin();
        $student = Student::create([
            'name' => 'Doni Saputra',
            'nim' => '240411444',
        ]);

        $this->post("/anggota/{$student->id}/hapus")
            ->assertRedirect('/anggota');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);

        // Menghapus ulang ID yang sudah terhapus tidak boleh 404
        $this->post("/anggota/{$student->id}/hapus")
            ->assertRedirect('/anggota');
    }

    public function test_can_delete_all_data_in_expenses_and_history(): void
    {
        $this->seed();
        $this->actingAsAdmin();
        $this->assertGreaterThan(0, Transaction::whereNull('student_id')->count());
        $this->assertGreaterThan(0, StudentDue::count());

        // Hapus semua data di Pemasukan & Pengeluaran -> hanya non-iuran yang terhapus
        $this->post('/transaksi/hapus-kas-umum')->assertRedirect();
        $this->assertSame(0, Transaction::whereNull('student_id')->count());
        $this->assertGreaterThan(0, StudentDue::count());

        // Hapus semua data di Riwayat & Rekap -> seluruh transaksi & rekap iuran terhapus
        $this->post('/transaksi/hapus-semua')->assertRedirect();
        $this->assertSame(0, Transaction::count());
        $this->assertSame(0, StudentDue::count());
    }
}
