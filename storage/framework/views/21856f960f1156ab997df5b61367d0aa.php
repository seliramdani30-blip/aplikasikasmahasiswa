<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'defaultType' => 'income',
    'availableBalance' => 0,
    'title' => 'Catat Transaksi',
    'subtitle' => 'Tambahkan pemasukan atau pengeluaran kas kelas.',
    'formName' => 'transaction',
    'modalId' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'defaultType' => 'income',
    'availableBalance' => 0,
    'title' => 'Catat Transaksi',
    'subtitle' => 'Tambahkan pemasukan atau pengeluaran kas kelas.',
    'formName' => 'transaction',
    'modalId' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="<?php echo e($modalId ? '' : 'bg-white rounded-xl border border-[#E4E2DA] p-5'); ?>">
    <?php if(!$modalId): ?>
        <div class="mb-4">
            <h2 class="text-base font-bold text-[#1E2421]"><?php echo e($title); ?></h2>
            <p class="text-xs text-[#5E6660] mt-0.5"><?php echo e($subtitle); ?></p>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('transactions.store')); ?>" method="POST" class="space-y-4">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="_form" value="<?php echo e($formName); ?>">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="tx-type-<?php echo e($formName); ?>" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Tipe Transaksi</label>
                <select id="tx-type-<?php echo e($formName); ?>" name="type"
                        class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                    <option value="income" <?php echo e(old('type', $defaultType) === 'income' ? 'selected' : ''); ?>>Pemasukan</option>
                    <option value="expense" <?php echo e(old('type', $defaultType) === 'expense' ? 'selected' : ''); ?>>Pengeluaran</option>
                </select>
            </div>

            <div>
                <label for="tx-date-<?php echo e($formName); ?>" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Tanggal</label>
                <input id="tx-date-<?php echo e($formName); ?>"
                       type="date"
                       name="transaction_date"
                       value="<?php echo e(old('transaction_date', now()->toDateString())); ?>"
                       required
                       class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="tx-amount-<?php echo e($formName); ?>" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Nominal (Rp)</label>
                <input id="tx-amount-<?php echo e($formName); ?>"
                       type="number"
                       name="amount"
                       min="100"
                       step="100"
                       placeholder="Masukkan Nominal"
                       value="<?php echo e(old('_form') === $formName ? old('amount') : ''); ?>"
                       required
                       class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm font-mono tabular-nums text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                <p class="mt-1 text-[11px] text-[#5E6660] tabular-nums">
                    Saldo tersedia: <span class="font-semibold text-[#1E2421]">Rp <?php echo e(number_format($availableBalance, 0, ',', '.')); ?></span>
                </p>
            </div>

            <div>
                <label for="tx-category-<?php echo e($formName); ?>" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Kategori</label>
                <input id="tx-category-<?php echo e($formName); ?>"
                       type="text"
                       name="category"
                       
                       placeholder="Masukkan kategori"
                       value="<?php echo e(old('_form') === $formName ? old('category') : ''); ?>"
                       required
                       class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                <!-- <datalist id="tx-category-list-<?php echo e($formName); ?>">
                    <?php if($defaultType === 'income'): ?>
                        <option value="Donasi / Sumbangan">
                        <option value="Usaha Dana / Bazar">
                        <option value="Denda Keterlambatan">
                        <option value="Pemasukan Lainnya">
                    <?php else: ?>
                        <option value="Fotokopi & Modul">
                        <option value="Konsumsi Rapat">
                        <option value="Alat Tulis Kelas">
                        <option value="Kebersihan & Perlengkapan">
                        <option value="Kegiatan Mahasiswa">
                    <?php endif; ?>
                </datalist> -->
            </div>
        </div>

        <div>
            <label for="tx-notes-<?php echo e($formName); ?>" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Catatan</label>
            <textarea id="tx-notes-<?php echo e($formName); ?>"
                      name="notes"
                      rows="2"
                      placeholder="Masukkan keterangan transaksi"
                      class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15"><?php echo e(old('_form') === $formName ? old('notes') : ''); ?></textarea>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-2">
            <?php if($modalId): ?>
                <button type="button"
                        onclick="closeModal('<?php echo e($modalId); ?>')"
                        class="rounded-lg border border-[#D7D4CA] bg-white hover:bg-[#F6F5F0] text-sm font-semibold text-[#4A524D] px-4 py-2.5 transition-colors cursor-pointer">
                    Batal
                </button>
            <?php endif; ?>
            <button type="submit"
                    class="rounded-lg bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-sm font-semibold px-4 py-2.5 transition-colors cursor-pointer">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>
<?php /**PATH C:\xampp\htdocs\kas_mahasiswa\resources\views/partials/transaction-form.blade.php ENDPATH**/ ?>