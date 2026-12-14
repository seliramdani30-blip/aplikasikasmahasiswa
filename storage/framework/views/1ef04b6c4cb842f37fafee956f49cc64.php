<?php $__env->startSection('title', 'Anggota & Iuran'); ?>
<?php $__env->startSection('page-title', 'Anggota & Status Iuran'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $setting = $summary['setting'];
        $activeForm = $errors->any() ? old('_form') : null;
    ?>

    <!-- Ringkasan Minggu Aktif, Pemilih Minggu & Tombol Aksi Terpisah -->
    <section class="bg-white rounded-xl border border-[#E4E2DA] p-5 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold uppercase tracking-wider bg-[#E9F3ED] text-[#1B4332]">
                        Iuran Mingguan
                    </span>
                    <?php if($isCurrentWeek): ?>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#F1EFE8] text-[#4A524D]">
                            Minggu Berjalan
                        </span>
                    <?php else: ?>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#FDF6E7] text-[#B45309]">
                            Arsip / Minggu Lain
                        </span>
                    <?php endif; ?>
                    <span class="text-xs text-[#5E6660] tabular-nums">
                        Terbayar: <strong class="text-[#1E2421]"><?php echo e($summary['paidStudentsCount']); ?> / <?php echo e($summary['totalStudents']); ?> Siswa</strong>
                    </span>
                    <span class="text-xs text-[#5E6660] tabular-nums">
                        • Nominal: <strong class="text-[#1E2421] font-mono">Rp <?php echo e(number_format($setting->default_dues_amount, 0, ',', '.')); ?></strong>
                    </span>
                </div>
                <h2 class="mt-1.5 text-lg font-bold text-[#1E2421]"><?php echo e($setting->active_period_label); ?></h2>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button type="button"
                        onclick="openModal('modal-period-setting')"
                        class="inline-flex items-center justify-center gap-1.5 h-9 rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] hover:bg-[#EFECE4] text-[#1E2421] text-xs font-semibold px-3.5 transition-colors cursor-pointer">
                    <svg class="w-4 h-4 text-[#5E6660]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                    Nominal Iuran
                </button>
                <button type="button"
                        onclick="openModal('modal-add-student')"
                        class="inline-flex items-center justify-center gap-1.5 h-9 rounded-lg bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-xs font-semibold px-4 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Mahasiswa
                </button>
            </div>
        </div>

        <!-- Pemilih Minggu Aktif & Tombol Kembali ke Minggu Berjalan -->
        <div class="pt-3 border-t border-[#EFECE4] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <form action="<?php echo e(route('members.period.update')); ?>" method="POST" class="flex flex-col sm:flex-row sm:items-center gap-2.5 flex-1">
                <?php echo csrf_field(); ?>
                <label for="week_key_selector" class="text-xs font-semibold text-[#4A524D] whitespace-nowrap">
                    Pilih Minggu Aktif:
                </label>
                <select id="week_key_selector"
                        name="week_key"
                        onchange="this.form.submit()"
                        class="w-full sm:max-w-sm rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-xs sm:text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F]">
                    <?php $__currentLoopData = $availableWeeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($week['key']); ?>" <?php echo e($week['key'] === $setting->active_period_key ? 'selected' : ''); ?>>
                            <?php echo e($week['label']); ?><?php echo e($week['is_current'] ? ' — (Minggu Berjalan)' : ''); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </form>

            <?php if(!$isCurrentWeek): ?>
                <form action="<?php echo e(route('members.period.current')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-[#B7DFC8] bg-[#E9F3ED] hover:bg-[#2D6A4F] hover:text-white text-[#1B4332] text-xs font-semibold px-3.5 py-2 transition-colors cursor-pointer whitespace-nowrap">
                        &larr; Kembali ke Minggu Berjalan
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <!-- Tabel Daftar Mahasiswa (Full Width & Bersih) -->
    <section class="bg-white rounded-xl border border-[#E4E2DA] overflow-hidden">
        <div class="p-5 border-b border-[#E4E2DA] space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#1E2421]">Daftar Mahasiswa</h2>
                    <p class="text-xs text-[#5E6660]">Klik tombol status untuk menandai Lunas / Belum Lunas secara cepat.</p>
                </div>
                <span class="text-xs font-medium text-[#5E6660] tabular-nums">
                    Menampilkan <?php echo e($students->count()); ?> mahasiswa
                </span>
            </div>

            <!-- Filter Status & Pencarian -->
            <form method="GET" action="<?php echo e(route('members.index')); ?>" class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1">
                    <input type="text"
                           name="search"
                           value="<?php echo e($search); ?>"
                           placeholder="Cari nama atau NIM mahasiswa..."
                           class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] pl-9 pr-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                    <svg class="w-4 h-4 text-[#6A736D] absolute left-3 top-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                    </svg>
                </div>

                <select name="status"
                        class="rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F]">
                    <option value="all" <?php echo e($status === 'all' ? 'selected' : ''); ?>>Semua Status</option>
                    <option value="paid" <?php echo e($status === 'paid' ? 'selected' : ''); ?>>Lunas</option>
                    <option value="unpaid" <?php echo e($status === 'unpaid' ? 'selected' : ''); ?>>Belum Lunas</option>
                </select>

                <button type="submit"
                        class="rounded-lg bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-sm font-semibold px-4 py-2 transition-colors cursor-pointer">
                    Cari
                </button>

                <?php if($search !== '' || $status !== 'all'): ?>
                    <a href="<?php echo e(route('members.index')); ?>"
                       class="inline-flex items-center justify-center rounded-lg border border-[#D7D4CA] bg-white hover:bg-[#F6F5F0] text-xs font-semibold text-[#4A524D] px-3 py-2">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F3F1E9] border-b border-[#E4E2DA] text-[11px] font-semibold uppercase tracking-wider text-[#4A524D]">
                        <th class="px-5 py-3">NIM</th>
                        <th class="px-5 py-3">Nama Mahasiswa</th>
                        <th class="px-5 py-3">Status (<?php echo e($setting->active_period_label); ?>)</th>
                        <th class="px-5 py-3 text-right">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4] text-sm">
                    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $isPaid = $student->isPaidForPeriod($setting->active_period_key);
                        ?>
                        <tr class="hover:bg-[#FBFAF7] transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap font-mono text-xs text-[#5E6660] tabular-nums">
                                <?php echo e($student->nim); ?>

                            </td>
                            <td class="px-5 py-3.5 font-semibold text-[#1E2421]">
                                <?php echo e($student->name); ?>

                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <?php if($isPaid): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#E9F3ED] text-[#1B4332]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#2D6A4F]"></span>
                                        Lunas
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FDF6E7] text-[#B45309]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#D97706]"></span>
                                        Belum Lunas
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form action="<?php echo e(route('members.toggle-due', $student)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php if($isPaid): ?>
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center min-w-[116px] h-8 px-3 rounded-lg text-xs font-semibold border border-[#D7D4CA] bg-white text-[#4A524D] hover:bg-[#FEF2F2] hover:text-[#B91C1C] hover:border-[#F3C6C6] transition-colors cursor-pointer">
                                                Batalkan Lunas
                                            </button>
                                        <?php else: ?>
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center min-w-[116px] h-8 px-3 rounded-lg text-xs font-semibold bg-[#2D6A4F] text-white hover:bg-[#1B4332] transition-colors cursor-pointer">
                                                Tandai Lunas
                                            </button>
                                        <?php endif; ?>
                                    </form>

                                    <form action="<?php echo e(route('members.destroy', $student->id)); ?>"
                                          method="POST"
                                          onsubmit="return confirm('Hapus mahasiswa <?php echo e(addslashes($student->name)); ?> dari daftar anggota?')">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-transparent text-[#6A736D] hover:text-[#B91C1C] hover:bg-[#FEF2F2] hover:border-[#F3C6C6] transition-colors cursor-pointer"
                                                title="Hapus Mahasiswa"
                                                aria-label="Hapus <?php echo e($student->name); ?>">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-[#5E6660]">
                                Tidak ada mahasiswa yang cocok dengan filter pencarian.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal 1: Form Tambah Mahasiswa -->
    <div id="modal-add-student"
         data-modal-dialog
         class="fixed inset-0 z-50 <?php echo e($activeForm === 'student' ? 'flex' : 'hidden'); ?> items-center justify-center bg-[#1E2421]/40 p-4"
         onclick="if (event.target === this) closeModal('modal-add-student')">
        <div class="bg-white rounded-xl border border-[#E4E2DA] w-full max-w-md p-5 sm:p-6 shadow-lg">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-bold text-[#1E2421]">Tambah Mahasiswa</h3>
                    <p class="text-xs text-[#5E6660] mt-0.5">Daftarkan anggota kelas baru ke daftar iuran.</p>
                </div>
                <button type="button" onclick="closeModal('modal-add-student')" class="text-[#5E6660] hover:text-[#1E2421] p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="<?php echo e(route('members.store')); ?>" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="_form" value="student">
                <div>
                    <label for="student_name" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Nama Lengkap</label>
                    <input id="student_name"
                           type="text"
                           name="name"
                           placeholder="Masukkan Nama Mahasiswa"
                           value="<?php echo e($activeForm === 'student' ? old('name') : ''); ?>"
                           required
                           class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                </div>

                <div>
                    <label for="student_nim" class="block text-xs font-semibold text-[#4A524D] mb-1.5">NIM</label>
                    <input id="student_nim"
                           type="text"
                           name="nim"
                           placeholder="Masukkan NIM Mahasiswa"
                           value="<?php echo e($activeForm === 'student' ? old('nim') : ''); ?>"
                           required
                           class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm font-mono text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" onclick="closeModal('modal-add-student')"
                            class="rounded-lg border border-[#D7D4CA] bg-white hover:bg-[#F6F5F0] text-sm font-semibold text-[#4A524D] px-4 py-2.5 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-sm font-semibold px-4 py-2.5 transition-colors cursor-pointer">
                        Simpan Mahasiswa
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Pengaturan Minggu & Nominal Iuran -->
    <div id="modal-period-setting"
         data-modal-dialog
         class="fixed inset-0 z-50 <?php echo e($activeForm === 'period' ? 'flex' : 'hidden'); ?> items-center justify-center bg-[#1E2421]/40 p-4"
         onclick="if (event.target === this) closeModal('modal-period-setting')">
        <div class="bg-white rounded-xl border border-[#E4E2DA] w-full max-w-md p-5 sm:p-6 shadow-lg">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-bold text-[#1E2421]">Pengaturan Iuran Mingguan</h3>
                    <p class="text-xs text-[#5E6660] mt-0.5">Ubah minggu aktif atau nominal iuran mingguan kelas.</p>
                </div>
                <button type="button" onclick="closeModal('modal-period-setting')" class="text-[#5E6660] hover:text-[#1E2421] p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="<?php echo e(route('members.period.update')); ?>" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="_form" value="period">

                <div>
                    <label for="modal_week_key" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Minggu Aktif</label>
                    <select id="modal_week_key" name="week_key"
                            class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F]">
                        <?php $__currentLoopData = $availableWeeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($week['key']); ?>" <?php echo e($week['key'] === $setting->active_period_key ? 'selected' : ''); ?>>
                                <?php echo e($week['label']); ?><?php echo e($week['is_current'] ? ' — (Minggu Berjalan)' : ''); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label for="default_dues_amount" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Nominal Iuran Mingguan (Rp)</label>
                    <input id="default_dues_amount" type="number" name="default_dues_amount" min="1000" step="500"
                           value="<?php echo e($setting->default_dues_amount); ?>" required
                           class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm font-mono tabular-nums text-[#1E2421] focus:outline-none focus:border-[#2D6A4F]">
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button" onclick="closeModal('modal-period-setting')"
                            class="rounded-lg border border-[#D7D4CA] bg-white hover:bg-[#F6F5F0] text-sm font-semibold text-[#4A524D] px-4 py-2.5 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-[#1E2421] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-4 py-2.5 transition-colors cursor-pointer">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kas_mahasiswa\resources\views/members/index.blade.php ENDPATH**/ ?>