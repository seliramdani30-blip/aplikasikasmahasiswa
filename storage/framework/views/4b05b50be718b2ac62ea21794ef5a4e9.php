<?php $__env->startSection('title', 'Riwayat & Rekap'); ?>
<?php $__env->startSection('page-title', 'Riwayat Transaksi & Rekap Siswa'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $setting = $summary['setting'];
    ?>

    <!-- Bar Filter & Ekspor CSV -->
    <section class="bg-white rounded-xl border border-[#E4E2DA] p-5 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-[#1E2421]">Riwayat Seluruh Transaksi</h2>
                <p class="text-xs text-[#5E6660]">Filter transaksi, hapus catatan dengan penyesuaian saldo otomatis, atau ekspor ke CSV.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('history.export-cash', ['type' => $type, 'search' => $search])); ?>"
                   class="inline-flex items-center justify-center gap-1.5 h-9 rounded-lg bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-xs font-semibold px-3.5 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/>
                    </svg>
                    Ekspor Rekap Kas (CSV)
                </a>

                <a href="<?php echo e(route('history.export-dues')); ?>"
                   class="inline-flex items-center justify-center gap-1.5 h-9 rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] hover:bg-[#EFECE4] text-[#1E2421] text-xs font-semibold px-3.5 transition-colors">
                    <svg class="w-4 h-4 text-[#2D6A4F]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Ekspor Status Iuran (CSV)
                </a>

                <form action="<?php echo e(route('transactions.destroy-all')); ?>"
                      method="POST"
                      onsubmit="return confirm('Hapus SEMUA data riwayat transaksi dan rekap iuran? Tindakan ini akan mengosongkan saldo kas dan mengatur ulang status iuran semua mahasiswa.')">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 h-9 rounded-lg border border-[#F3C6C6] bg-[#FEF2F2] hover:bg-[#B91C1C] hover:text-white hover:border-[#B91C1C] text-[#B91C1C] text-xs font-semibold px-3.5 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Semua Data
                    </button>
                </form>
            </div>
        </div>

        <!-- Form Filter & Pencarian -->
        <form method="GET" action="<?php echo e(route('history.index')); ?>" class="flex flex-col sm:flex-row gap-2.5">
            <div class="relative flex-1">
                <input type="text"
                       name="search"
                       value="<?php echo e($search); ?>"
                       placeholder="Cari kategori, catatan, nama mahasiswa, atau NIM..."
                       class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] pl-9 pr-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                <svg class="w-4 h-4 text-[#6A736D] absolute left-3 top-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
            </div>

            <select name="type"
                    class="rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F]">
                <option value="all" <?php echo e($type === 'all' ? 'selected' : ''); ?>>Semua Tipe</option>
                <option value="income" <?php echo e($type === 'income' ? 'selected' : ''); ?>>Pemasukan</option>
                <option value="expense" <?php echo e($type === 'expense' ? 'selected' : ''); ?>>Pengeluaran</option>
            </select>

            <button type="submit"
                    class="rounded-lg bg-[#1E2421] hover:bg-[#2D6A4F] text-white text-sm font-semibold px-4 py-2 transition-colors cursor-pointer">
                Terapkan Filter
            </button>

            <?php if($search !== '' || $type !== 'all'): ?>
                <a href="<?php echo e(route('history.index')); ?>"
                   class="inline-flex items-center justify-center rounded-lg border border-[#D7D4CA] bg-white hover:bg-[#F6F5F0] text-xs font-semibold text-[#4A524D] px-3 py-2">
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </section>

    <!-- Tabel Riwayat Transaksi -->
    <section class="bg-white rounded-xl border border-[#E4E2DA] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F3F1E9] border-b border-[#E4E2DA] text-[11px] font-semibold uppercase tracking-wider text-[#4A524D]">
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Tipe</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Catatan</th>
                        <th class="px-5 py-3 text-right">Nominal</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4] text-sm">
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-[#FBFAF7] transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap font-mono text-xs text-[#5E6660] tabular-nums">
                                <?php echo e($tx->transaction_date->format('d/m/Y')); ?>

                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <?php if($tx->type === 'income'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#E9F3ED] text-[#1B4332]">
                                        Pemasukan
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#FEF2F2] text-[#B91C1C]">
                                        Pengeluaran
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-[#1E2421] whitespace-nowrap">
                                <?php echo e($tx->category); ?>

                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#4A524D] max-w-md">
                                <?php echo e($tx->notes ?: '-'); ?>

                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right font-mono font-semibold tabular-nums <?php echo e($tx->type === 'income' ? 'text-[#2D6A4F]' : 'text-[#B91C1C]'); ?>">
                                <?php echo e($tx->type === 'income' ? '+' : '-'); ?> Rp <?php echo e(number_format($tx->amount, 0, ',', '.')); ?>

                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <form action="<?php echo e(route('transactions.destroy', $tx)); ?>"
                                      method="POST"
                                      onsubmit="return confirm('Hapus transaksi ini? Saldo kas<?php echo e($tx->studentDue ? ' dan status iuran mahasiswa terkait' : ''); ?> akan disesuaikan.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-transparent text-[#6A736D] hover:text-[#B91C1C] hover:bg-[#FEF2F2] hover:border-[#F3C6C6] transition-colors cursor-pointer"
                                            title="Hapus Transaksi"
                                            aria-label="Hapus Transaksi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                      </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-[#5E6660]">
                                Tidak ada transaksi yang sesuai dengan filter.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tabel Rekap Per Siswa -->
    <section class="bg-white rounded-xl border border-[#E4E2DA] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E2DA] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-[#1E2421]">Rekap Iuran Per Siswa</h2>
                <p class="text-xs text-[#5E6660]">Ringkasan total kontribusi dan status periode aktif (<?php echo e($setting->active_period_label); ?>)</p>
            </div>
            <span class="text-xs font-semibold text-[#1B4332] bg-[#E9F3ED] px-2.5 py-1 rounded-md">
                <?php echo e($summary['paidStudentsCount']); ?> / <?php echo e($summary['totalStudents']); ?> Lunas Periode Ini
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F3F1E9] border-b border-[#E4E2DA] text-[11px] font-semibold uppercase tracking-wider text-[#4A524D]">
                        <th class="px-5 py-3">NIM</th>
                        <th class="px-5 py-3">Nama Mahasiswa</th>
                        <th class="px-5 py-3">Status Periode Aktif</th>
                        <th class="px-5 py-3 text-center">Periode Lunas</th>
                        <th class="px-5 py-3 text-right">Total Kontribusi</th>
                        <th class="px-5 py-3 text-right">Terakhir Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4] text-sm">
                    <?php $__empty_1 = true; $__currentLoopData = $studentRecaps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recap): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-[#FBFAF7] transition-colors">
                            <td class="px-5 py-3 whitespace-nowrap font-mono text-xs text-[#5E6660] tabular-nums">
                                <?php echo e($recap['student']->nim); ?>

                            </td>
                            <td class="px-5 py-3 font-semibold text-[#1E2421]">
                                <?php echo e($recap['student']->name); ?>

                            </td>
                            <td class="px-5 py-3 whitespace-nowrap">
                                <?php if($recap['is_paid_active']): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E9F3ED] text-[#1B4332]">
                                        Lunas
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FDF6E7] text-[#B45309]">
                                        Belum Lunas
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3 whitespace-nowrap text-center font-mono text-xs text-[#4A524D] tabular-nums">
                                <?php echo e($recap['total_periods']); ?>x
                            </td>
                            <td class="px-5 py-3 whitespace-nowrap text-right font-mono font-semibold text-[#1E2421] tabular-nums">
                                Rp <?php echo e(number_format($recap['total_contributed'], 0, ',', '.')); ?>

                            </td>
                            <td class="px-5 py-3 whitespace-nowrap text-right font-mono text-xs text-[#5E6660] tabular-nums">
                                <?php echo e($recap['last_paid_at'] ? $recap['last_paid_at']->format('d/m/Y') : '-'); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-[#5E6660]">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\kas_mahasiswa\resources\views/history/index.blade.php ENDPATH**/ ?>