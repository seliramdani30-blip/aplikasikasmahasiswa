@props([
    'defaultType' => 'income',
    'availableBalance' => 0,
    'title' => 'Catat Transaksi',
    'subtitle' => 'Tambahkan pemasukan atau pengeluaran kas kelas.',
    'formName' => 'transaction',
    'modalId' => null,
])

<div class="{{ $modalId ? '' : 'bg-white rounded-xl border border-[#E4E2DA] p-5' }}">
    @if (!$modalId)
        <div class="mb-4">
            <h2 class="text-base font-bold text-[#1E2421]">{{ $title }}</h2>
            <p class="text-xs text-[#5E6660] mt-0.5">{{ $subtitle }}</p>
        </div>
    @endif

    <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="_form" value="{{ $formName }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="tx-type-{{ $formName }}" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Tipe Transaksi</label>
                <select id="tx-type-{{ $formName }}" name="type"
                        class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                    <option value="income" {{ old('type', $defaultType) === 'income' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="expense" {{ old('type', $defaultType) === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>

            <div>
                <label for="tx-date-{{ $formName }}" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Tanggal</label>
                <input id="tx-date-{{ $formName }}"
                       type="date"
                       name="transaction_date"
                       value="{{ old('transaction_date', now()->toDateString()) }}"
                       required
                       class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="tx-amount-{{ $formName }}" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Nominal (Rp)</label>
                <input id="tx-amount-{{ $formName }}"
                       type="number"
                       name="amount"
                       min="100"
                       step="100"
                       placeholder="Masukkan Nominal"
                       value="{{ old('_form') === $formName ? old('amount') : '' }}"
                       required
                       class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm font-mono tabular-nums text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                <p class="mt-1 text-[11px] text-[#5E6660] tabular-nums">
                    Saldo tersedia: <span class="font-semibold text-[#1E2421]">Rp {{ number_format($availableBalance, 0, ',', '.') }}</span>
                </p>
            </div>

            <div>
                <label for="tx-category-{{ $formName }}" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Kategori</label>
                <input id="tx-category-{{ $formName }}"
                       type="text"
                       name="category"
                       
                       placeholder="Masukkan kategori"
                       value="{{ old('_form') === $formName ? old('category') : '' }}"
                       required
                       class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">
                <!-- <datalist id="tx-category-list-{{ $formName }}">
                    @if ($defaultType === 'income')
                        <option value="Donasi / Sumbangan">
                        <option value="Usaha Dana / Bazar">
                        <option value="Denda Keterlambatan">
                        <option value="Pemasukan Lainnya">
                    @else
                        <option value="Fotokopi & Modul">
                        <option value="Konsumsi Rapat">
                        <option value="Alat Tulis Kelas">
                        <option value="Kebersihan & Perlengkapan">
                        <option value="Kegiatan Mahasiswa">
                    @endif
                </datalist> -->
            </div>
        </div>

        <div>
            <label for="tx-notes-{{ $formName }}" class="block text-xs font-semibold text-[#4A524D] mb-1.5">Catatan</label>
            <textarea id="tx-notes-{{ $formName }}"
                      name="notes"
                      rows="2"
                      placeholder="Masukkan keterangan transaksi"
                      class="w-full rounded-lg border border-[#D7D4CA] bg-[#FBFAF7] px-3 py-2 text-sm text-[#1E2421] focus:outline-none focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15">{{ old('_form') === $formName ? old('notes') : '' }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-2">
            @if ($modalId)
                <button type="button"
                        onclick="closeModal('{{ $modalId }}')"
                        class="rounded-lg border border-[#D7D4CA] bg-white hover:bg-[#F6F5F0] text-sm font-semibold text-[#4A524D] px-4 py-2.5 transition-colors cursor-pointer">
                    Batal
                </button>
            @endif
            <button type="submit"
                    class="rounded-lg bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-sm font-semibold px-4 py-2.5 transition-colors cursor-pointer">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>
