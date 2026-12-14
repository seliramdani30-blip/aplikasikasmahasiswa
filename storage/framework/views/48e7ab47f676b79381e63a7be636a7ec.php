<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard Kas Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $setting = $summary['setting'];
        $percentage = $summary['totalStudents'] > 0
            ? round(($summary['paidStudentsCount'] / $summary['totalStudents']) * 100)
            : 0;
        $hour = (int) now()->format('G');
        $greeting = match (true) {
            $hour >= 5 && $hour < 11 => 'Selamat Pagi',
            $hour >= 11 && $hour < 15 => 'Selamat Siang',
            $hour >= 15 && $hour < 18 => 'Selamat Sore',
            default => 'Selamat Malam',
        };
    ?>

    <!-- Sapaan Besar di Atas Kartu Statistik -->
    <section class="rounded-xl border border-[#C6E0D0] bg-[#E9F3ED]/65 px-5 py-4 sm:px-6 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1B4332]">
                <span class="js-greeting-word"><?php echo e($greeting); ?></span>, Seli Ramdani
            </h2>
        </div>
        <div class="shrink-0">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#C6E0D0] text-xs font-semibold text-[#1B4332]">
                <span class="w-2 h-2 rounded-full bg-[#2D6A4F]"></span>
                <?php echo e($setting->active_period_label); ?>

            </span>
        </div>
    </section>

    <!-- 4 Kartu Statistik Berbasis Grid -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" aria-label="Ringkasan Statistik Kas">
        <!-- Kartu 1: Total Pemasukan Kas -->
        <div class="bg-white rounded-xl border border-[#E4E2DA] border-t-4 border-t-[#2D6A4F] p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#5E6660]">Total Pemasukan</span>
                <span class="w-8 h-8 rounded-lg bg-[#E9F3ED] text-[#2D6A4F] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-5 5m5-5l5 5"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-[#1E2421] font-mono tabular-nums">
                Rp <?php echo e(number_format($summary['totalIncome'], 0, ',', '.')); ?>

            </p>
            <p class="mt-1 text-xs text-[#5E6660]">Akumulasi iuran &amp; pemasukan lain</p>
        </div>

        <!-- Kartu 2: Total Pengeluaran Kas -->
        <div class="bg-white rounded-xl border border-[#E4E2DA] border-t-4 border-t-[#C2410C] p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#5E6660]">Total Pengeluaran</span>
                <span class="w-8 h-8 rounded-lg bg-[#FEF2F2] text-[#B91C1C] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0l-5-5m5 5l5-5"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-[#1E2421] font-mono tabular-nums">
                Rp <?php echo e(number_format($summary['totalExpense'], 0, ',', '.')); ?>

            </p>
            <p class="mt-1 text-xs text-[#5E6660]">Total belanja &amp; keperluan kelas</p>
        </div>

        <!-- Kartu 3: Saldo Kas Tersisa -->
        <div class="bg-[#F8FBF9] rounded-xl border border-[#C6E0D0] border-t-4 border-t-[#0F766E] p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#2C5244]">Saldo Kas Tersisa</span>
                <span class="w-8 h-8 rounded-lg bg-[#E2F2EE] text-[#0F766E] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 11h18M5 15h6m-8 4h18a1 1 0 001-1V6a1 1 0 00-1-1H3a1 1 0 00-1 1v12a1 1 0 001 1z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-[#1B4332] font-mono tabular-nums">
                Rp <?php echo e(number_format($summary['balance'], 0, ',', '.')); ?>

            </p>
            <p class="mt-1 text-xs text-[#4A6B5C]">Otomatis (Pemasukan − Pengeluaran)</p>
        </div>

        <!-- Kartu 4: Jumlah Mahasiswa Lunas Periode Ini -->
        <div class="bg-white rounded-xl border border-[#E4E2DA] border-t-4 border-t-[#D97706] p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#5E6660]">Mahasiswa Lunas</span>
                <span class="w-8 h-8 rounded-lg bg-[#FDF6E7] text-[#B45309] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-[#1E2421] tabular-nums">
                <?php echo e($summary['paidStudentsCount']); ?> / <?php echo e($summary['totalStudents']); ?> Siswa
            </p>
            <div class="mt-2">
                <div class="w-full h-1.5 rounded-full bg-[#ECEAE2] overflow-hidden">
                    <div class="h-full bg-[#2D6A4F] rounded-full" style="width: <?php echo e($percentage); ?>%"></div>
                </div>
                <p class="mt-1 text-xs text-[#5E6660]">
                    <?php echo e($setting->active_period_label); ?> (<?php echo e($percentage); ?>%)
                </p>
                <?php if(!$setting->isCurrentWeek()): ?>
                    <form action="<?php echo e(route('members.period.current')); ?>" method="POST" class="mt-2">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-[11px] font-semibold text-[#2D6A4F] hover:underline cursor-pointer">
                            &larr; Kembali ke Minggu Berjalan
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Grid Konten Utama Dashboard -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Aktivitas Terbaru (2 kolom) -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-[#E4E2DA] overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E4E2DA] flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#1E2421]">Aktivitas Transaksi Terbaru</h2>
                    <p class="text-xs text-[#5E6660]">8 catatan pemasukan &amp; pengeluaran terakhir</p>
                </div>
                <a href="<?php echo e(route('history.index')); ?>" class="text-xs font-semibold text-[#2D6A4F] hover:text-[#1B4332] whitespace-nowrap">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F3F1E9] border-b border-[#E4E2DA] text-[11px] font-semibold uppercase tracking-wider text-[#4A524D]">
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Kategori &amp; Catatan</th>
                            <th class="px-5 py-3">Tipe</th>
                            <th class="px-5 py-3 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE4] text-sm">
                        <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-[#FBFAF7] transition-colors">
                                <td class="px-5 py-3 whitespace-nowrap text-xs text-[#5E6660] font-mono tabular-nums">
                                    <?php echo e($tx->transaction_date->format('d/m/Y')); ?>

                                </td>
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-[#1E2421]"><?php echo e($tx->category); ?></p>
                                    <?php if($tx->notes): ?>
                                        <p class="text-xs text-[#5E6660] line-clamp-1"><?php echo e($tx->notes); ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <?php if($tx->type === 'income'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-[#E9F3ED] text-[#1B4332]">
                                            Pemasukan
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-[#FEF2F2] text-[#B91C1C]">
                                            Pengeluaran
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap text-right font-mono font-semibold tabular-nums <?php echo e($tx->type === 'income' ? 'text-[#2D6A4F]' : 'text-[#B91C1C]'); ?>">
                                    <?php echo e($tx->type === 'income' ? '+' : '-'); ?> Rp <?php echo e(number_format($tx->amount, 0, ',', '.')); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-[#5E6660]">
                                    Belum ada transaksi tercatat.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mahasiswa Belum Lunas Periode Aktif (1 kolom) -->
        <div class="bg-white rounded-xl border border-[#E4E2DA] flex flex-col justify-between">
            <div>
                <div class="px-5 py-4 border-b border-[#E4E2DA] flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold text-[#1E2421]">Belum Lunas (<?php echo e($setting->active_period_label); ?>)</h2>
                        <p class="text-xs text-[#5E6660]">Tandai lunas cepat dari ringkasan</p>
                    </div>
                </div>

                <ul class="divide-y divide-[#EFECE4]">
                    <?php $__empty_1 = true; $__currentLoopData = $unpaidStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#1E2421] truncate"><?php echo e($student->name); ?></p>
                                <p class="text-xs text-[#5E6660] font-mono tabular-nums"><?php echo e($student->nim); ?></p>
                            </div>
                            <form action="<?php echo e(route('members.toggle-due', $student)); ?>" method="POST" class="shrink-0">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#2D6A4F] text-white hover:bg-[#1B4332] transition-colors whitespace-nowrap cursor-pointer">
                                    Tandai Lunas
                                </button>
                            </form>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="px-5 py-8 text-center text-sm text-[#2D6A4F] font-medium">
                            Semua mahasiswa sudah lunas periode ini.
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="px-5 py-3.5 bg-[#FBFAF7] border-t border-[#E4E2DA] rounded-b-xl flex items-center justify-between">
                <a href="<?php echo e(route('members.index')); ?>" class="text-xs font-semibold text-[#2D6A4F] hover:text-[#1B4332]">
                    Kelola Anggota &amp; Iuran &rarr;
                </a>
                <a href="<?php echo e(route('expenses.index')); ?>" class="text-xs font-semibold text-[#5E6660] hover:text-[#1E2421]">
                    Pemasukan &amp; Pengeluaran &rarr;
                </a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kas_mahasiswa\resources\views/dashboard.blade.php ENDPATH**/ ?>