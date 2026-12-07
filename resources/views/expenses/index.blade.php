
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Transaksi Pengeluaran
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Kelola dan pantau seluruh pengeluaran operasional Gween Salon.
                </p>
            </div>

            <a href="{{ route('expenses.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#513B30] transition">
                <span class="text-lg">+</span>
                Tambah Pengeluaran
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ALERT --}}
            @if(session('success'))
                <div class="mb-5 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- FILTER --}}
            <div class="bg-white rounded-2xl shadow-sm border border-[#E8DCCB] p-5 mb-6">
                <form action="{{ route('expenses.index') }}" method="GET">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">

                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-[#3B2A23] mb-2">
                                Cari Pengeluaran
                            </label>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Nomor transaksi atau keterangan..."
                                   class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3B2A23] mb-2">
                                Kategori
                            </label>
                            <select name="category"
                                    class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3B2A23] mb-2">
                                Dari Tanggal
                            </label>
                            <input type="date"
                                   name="start_date"
                                   value="{{ request('start_date') }}"
                                   class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#3B2A23] mb-2">
                                Sampai Tanggal
                            </label>
                            <input type="date"
                                   name="end_date"
                                   value="{{ request('end_date') }}"
                                   class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 mt-4">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#513B30] transition">
                            Terapkan Filter
                        </button>

                        <a href="{{ route('expenses.index') }}"
                           class="px-5 py-2.5 rounded-xl bg-[#F3EDE5] text-[#3B2A23] text-sm font-semibold hover:bg-[#E8DCCB] transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- TABEL --}}
            <div class="bg-white rounded-2xl shadow-sm border border-[#E8DCCB] overflow-hidden">

                <div class="p-5 border-b border-[#E8DCCB] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-lg font-bold text-[#3B2A23]">
                            Daftar Pengeluaran
                        </h3>
                        <p class="text-sm text-[#8B7768] mt-1">
                            Menampilkan transaksi pengeluaran salon.
                        </p>
                    </div>

                    <span class="text-sm text-[#6E5A4F]">
                        Total: {{ $expenses->total() }} transaksi
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E8DCCB]">
                        <thead class="bg-[#F8F4EF]">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold text-[#6E5A4F] uppercase whitespace-nowrap">
                                    No.
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-[#6E5A4F] uppercase whitespace-nowrap">
                                    Transaksi
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-[#6E5A4F] uppercase whitespace-nowrap">
                                    Kategori
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-[#6E5A4F] uppercase whitespace-nowrap">
                                    Keterangan
                                </th>
                                <th class="px-5 py-4 text-right text-xs font-bold text-[#6E5A4F] uppercase whitespace-nowrap">
                                    Nominal
                                </th>
                                <th class="px-5 py-4 text-center text-xs font-bold text-[#6E5A4F] uppercase whitespace-nowrap">
                                    Pembayaran
                                </th>
                                <th class="px-5 py-4 text-center text-xs font-bold text-[#6E5A4F] uppercase whitespace-nowrap">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-[#F0E8DF]">
                            @forelse($expenses as $index => $expense)
                                <tr class="hover:bg-[#FCFAF7] transition">

                                    <td class="px-5 py-4 text-sm text-[#6E5A4F]">
                                        {{ $expenses->firstItem() + $index }}
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-[#3B2A23]">
                                            {{ $expense->expense_number }}
                                        </div>
                                        <div class="text-xs text-[#8B7768] mt-1">
                                            {{ $expense->expense_date->format('d/m/Y') }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex px-3 py-1 rounded-full bg-[#F3EDE5] text-[#6E5A4F] text-xs font-medium">
                                            {{ $expense->category->name ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="text-sm font-medium text-[#3B2A23]">
                                            {{ $expense->description }}
                                        </div>
                                        @if($expense->reference_number)
                                            <div class="text-xs text-[#8B7768] mt-1">
                                                Ref: {{ $expense->reference_number }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <span class="text-sm font-bold text-red-700">
                                            Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        @php
                                            $paymentLabels = [
                                                'cash' => 'Tunai',
                                                'transfer' => 'Transfer',
                                                'qris' => 'QRIS',
                                                'debit' => 'Debit',
                                                'credit' => 'Kredit',
                                                'other' => 'Lainnya',
                                            ];
                                        @endphp

                                        <span class="text-xs font-medium text-[#6E5A4F]">
                                            {{ $paymentLabels[$expense->payment_method] ?? $expense->payment_method }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('expenses.show', $expense) }}"
                                               class="px-3 py-2 rounded-lg bg-[#F3EDE5] text-[#6E5A4F] text-xs font-semibold hover:bg-[#E8DCCB] transition">
                                                Detail
                                            </a>

                                            <a href="{{ route('expenses.edit', $expense) }}"
                                               class="px-3 py-2 rounded-lg bg-[#EAF1F8] text-blue-700 text-xs font-semibold hover:bg-blue-100 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('expenses.destroy', $expense) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus transaksi pengeluaran ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-2 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center">
                                        <div class="text-4xl mb-3">◇</div>
                                        <p class="text-sm font-semibold text-[#3B2A23]">
                                            Belum ada transaksi pengeluaran
                                        </p>
                                        <p class="text-xs text-[#8B7768] mt-1">
                                            Silakan tambahkan transaksi pengeluaran pertama.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($expenses->hasPages())
                    <div class="p-5 border-t border-[#E8DCCB]">
                        {{ $expenses->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
