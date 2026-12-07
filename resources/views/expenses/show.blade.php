
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Detail Pengeluaran
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Informasi lengkap transaksi pengeluaran Gween Salon.
                </p>
            </div>

            <a href="{{ route('expenses.index') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#F3EDE5] text-[#3B2A23] text-sm font-semibold hover:bg-[#E8DCCB] transition">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER TRANSAKSI --}}
            <div class="bg-white rounded-2xl shadow-sm border border-[#E8DCCB] p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#8B7768]">
                            Nomor Transaksi
                        </p>

                        <h3 class="text-xl font-bold text-[#3B2A23] mt-1">
                            {{ $expense->expense_number }}
                        </h3>

                        <p class="text-sm text-[#8B7768] mt-2">
                            Dicatat pada {{ $expense->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div class="md:text-right">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#8B7768]">
                            Total Pengeluaran
                        </p>

                        <p class="text-3xl font-bold text-red-700 mt-1">
                            Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- INFORMASI --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-[#E8DCCB] overflow-hidden">

                    <div class="p-5 border-b border-[#E8DCCB]">
                        <h3 class="font-bold text-[#3B2A23]">
                            Informasi Transaksi
                        </h3>
                    </div>

                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">

                        <div>
                            <p class="text-xs text-[#8B7768] mb-1">Tanggal Pengeluaran</p>
                            <p class="text-sm font-semibold text-[#3B2A23]">
                                {{ $expense->expense_date->format('d F Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#8B7768] mb-1">Kategori</p>
                            <p class="text-sm font-semibold text-[#3B2A23]">
                                {{ $expense->category->name ?? '-' }}
                            </p>
                        </div>

                        <div class="sm:col-span-2">
                            <p class="text-xs text-[#8B7768] mb-1">Keterangan</p>
                            <p class="text-sm font-semibold text-[#3B2A23]">
                                {{ $expense->description }}
                            </p>
                        </div>

                        @php
                            $paymentLabels = [
                                'cash' => 'Tunai',
                                'transfer' => 'Transfer Bank',
                                'qris' => 'QRIS',
                                'debit' => 'Kartu Debit',
                                'credit' => 'Kartu Kredit',
                                'other' => 'Lainnya',
                            ];
                        @endphp

                        <div>
                            <p class="text-xs text-[#8B7768] mb-1">Metode Pembayaran</p>
                            <p class="text-sm font-semibold text-[#3B2A23]">
                                {{ $paymentLabels[$expense->payment_method] ?? $expense->payment_method }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#8B7768] mb-1">Nomor Referensi</p>
                            <p class="text-sm font-semibold text-[#3B2A23]">
                                {{ $expense->reference_number ?: '-' }}
                            </p>
                        </div>

                        <div class="sm:col-span-2">
                            <p class="text-xs text-[#8B7768] mb-1">Dicatat Oleh</p>
                            <p class="text-sm font-semibold text-[#3B2A23]">
                                {{ $expense->creator->name ?? '-' }}
                            </p>
                        </div>

                        <div class="sm:col-span-2">
                            <p class="text-xs text-[#8B7768] mb-1">Catatan Tambahan</p>
                            <p class="text-sm text-[#3B2A23] whitespace-pre-line">
                                {{ $expense->notes ?: 'Tidak ada catatan tambahan.' }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- BUKTI PEMBAYARAN --}}
                <div class="bg-white rounded-2xl shadow-sm border border-[#E8DCCB] overflow-hidden">

                    <div class="p-5 border-b border-[#E8DCCB]">
                        <h3 class="font-bold text-[#3B2A23]">
                            Bukti Pengeluaran
                        </h3>
                    </div>

                    <div class="p-5">

                        @if($expense->receipt_path)
                            <a href="{{ asset('storage/' . $expense->receipt_path) }}"
                               target="_blank"
                               class="block">
                                <img src="{{ asset('storage/' . $expense->receipt_path) }}"
                                     alt="Bukti pengeluaran"
                                     class="w-full rounded-xl border border-[#E8DCCB] object-cover">

                                <p class="text-xs text-center text-[#A88769] font-semibold mt-3">
                                    Klik untuk melihat gambar penuh
                                </p>
                            </a>
                        @else
                            <div class="rounded-xl bg-[#FCFAF7] border border-dashed border-[#D6C3AD] p-8 text-center">
                                <div class="text-4xl text-[#A88769] mb-3">◇</div>
                                <p class="text-sm font-semibold text-[#3B2A23]">
                                    Belum Ada Bukti
                                </p>
                                <p class="text-xs text-[#8B7768] mt-1">
                                    Tidak ada gambar bukti pengeluaran.
                                </p>
                            </div>
                        @endif

                    </div>
                </div>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="mt-6 flex flex-wrap justify-end gap-3">

                <a href="{{ route('expenses.edit', $expense) }}"
                   class="px-5 py-3 rounded-xl bg-[#A88769] text-white text-sm font-semibold hover:bg-[#927254] transition">
                    Edit Pengeluaran
                </a>

                <a href="{{ route('expenses.index') }}"
                   class="px-5 py-3 rounded-xl bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#513B30] transition">
                    Kembali ke Daftar
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
