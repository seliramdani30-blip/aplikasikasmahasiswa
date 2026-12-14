@extends('layouts.app')

@section('title', 'Pemasukan & Pengeluaran')
@section('page-title', 'Pemasukan & Pengeluaran')

@section('content')
    @php
        $activeForm = $errors->any() ? old('_form') : null;
    @endphp

    <!-- Banner Saldo Tersedia & Tombol Catat Transaksi Terpisah -->
    <section class="bg-white rounded-xl border border-[#E4E2DA] p-5 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#5E6660]">Saldo Kas Tersedia</p>
                <p class="mt-1 text-2xl font-bold text-[#1B4332] font-mono tabular-nums">
                    Rp {{ number_format($summary['balance'], 0, ',', '.') }}
                </p>
                <p class="mt-0.5 text-xs text-[#5E6660]">
                    Pengeluaran otomatis divalidasi agar tidak melebihi saldo kas yang tersedia.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="px-3.5 py-2 rounded-lg bg-[#FBFAF7] border border-[#E4E2DA] text-xs">
                    <span class="text-[#5E6660] block">Pemasukan Lain (Non-Iuran)</span>
                    <span class="font-bold text-[#2D6A4F] font-mono tabular-nums">Rp {{ number_format($otherIncomeTotal, 0, ',', '.') }}</span>
                </div>
                <div class="px-3.5 py-2 rounded-lg bg-[#FBFAF7] border border-[#E4E2DA] text-xs">
                    <span class="text-[#5E6660] block">Total Pengeluaran</span>
                    <span class="font-bold text-[#B91C1C] font-mono tabular-nums">Rp {{ number_format($summary['totalExpense'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="pt-3.5 border-t border-[#EFECE4] flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-[#5E6660]">
                Kelola pemasukan tambahan &amp; pengeluaran operasional kelas secara terpisah dari iuran wajib.
            </p>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        onclick="openModal('modal-add-transaction')"
                        class="inline-flex items-center justify-center gap-1.5 h-9 rounded-lg bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-xs font-semibold px-4 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Catat Pemasukan / Pengeluaran
                </button>
                <form action="{{ route('transactions.destroy-non-dues') }}"
                      method="POST"
                      onsubmit="return confirm('Hapus SEMUA data pemasukan lain & pengeluaran kas umum? Data iuran wajib mahasiswa tidak akan ikut terhapus.')">
                    @csrf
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
    </section>

    <!-- Tabel Daftar Pemasukan Lain & Pengeluaran (Non-Iuran) -->
    <section class="bg-white rounded-xl border border-[#E4E2DA] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E4E2DA] flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#1E2421]">Kas Umum (Non-Iuran Mahasiswa)</h2>
                <p class="text-xs text-[#5E6660]">Transaksi pemasukan tambahan &amp; pengeluaran operasional kelas ({{ $transactions->count() }} transaksi)</p>
            </div>
            <a href="{{ route('history.index') }}" class="text-xs font-semibold text-[#2D6A4F] hover:text-[#1B4332]">
                Lihat Semua + Iuran di Riwayat &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F3F1E9] border-b border-[#E4E2DA] text-[11px] font-semibold uppercase tracking-wider text-[#4A524D]">
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Tipe</th>
                        <th class="px-5 py-3">Kategori &amp; Catatan</th>
                        <th class="px-5 py-3 text-right">Nominal</th>
                        <th class="px-5 py-3 text-right">Hapus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFECE4] text-sm">
                    @forelse ($transactions as $tx)
                        <tr class="hover:bg-[#FBFAF7] transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs font-mono text-[#5E6660] tabular-nums">
                                {{ $tx->transaction_date->format('d/m/Y') }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if ($tx->type === 'income')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#E9F3ED] text-[#1B4332]">
                                        Pemasukan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#FEF2F2] text-[#B91C1C]">
                                        Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#1E2421]">{{ $tx->category }}</p>
                                @if ($tx->notes)
                                    <p class="text-xs text-[#5E6660] mt-0.5">{{ $tx->notes }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right font-mono font-semibold tabular-nums {{ $tx->type === 'income' ? 'text-[#2D6A4F]' : 'text-[#B91C1C]' }}">
                                {{ $tx->type === 'income' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <form action="{{ route('transactions.destroy', $tx) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus transaksi ini? Saldo kas{{ $tx->studentDue ? ' dan status iuran mahasiswa terkait' : '' }} akan otomatis disesuaikan.')">
                                    @csrf
                                    @method('DELETE')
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
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-[#5E6660]">
                                Belum ada transaksi pemasukan atau pengeluaran yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal: Form Catat Pemasukan / Pengeluaran -->
    <div id="modal-add-transaction"
         data-modal-dialog
         class="fixed inset-0 z-50 {{ $activeForm === 'expense_tx' ? 'flex' : 'hidden' }} items-center justify-center bg-[#1E2421]/40 p-4"
         onclick="if (event.target === this) closeModal('modal-add-transaction')">
        <div class="bg-white rounded-xl border border-[#E4E2DA] w-full max-w-lg p-5 sm:p-6 shadow-lg">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-bold text-[#1E2421]">Catat Pemasukan / Pengeluaran</h3>
                    <p class="text-xs text-[#5E6660] mt-0.5">Pilih tipe transaksi, nominal, kategori, tanggal, dan catatan.</p>
                </div>
                <button type="button" onclick="closeModal('modal-add-transaction')" class="text-[#5E6660] hover:text-[#1E2421] p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @include('partials.transaction-form', [
                'defaultType' => 'expense',
                'availableBalance' => $summary['balance'],
                'formName' => 'expense_tx',
                'modalId' => 'modal-add-transaction',
            ])
        </div>
    </div>
@endsection
