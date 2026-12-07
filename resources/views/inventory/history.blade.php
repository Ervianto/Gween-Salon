
<x-app-layout>
<div class="p-6 space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('inventory.index') }}"
               class="text-sm text-[#A88769] hover:text-[#49372F] font-semibold">
                ← Kembali ke Manajemen Stok
            </a>

            <h1 class="text-2xl font-bold text-[#49372F] mt-3">
                Riwayat Pergerakan Stok
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Catatan seluruh transaksi stok masuk dan stok keluar.
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('inventory.create', ['type' => 'in']) }}"
               class="px-4 py-2.5 rounded-xl bg-green-700 text-white text-sm font-semibold hover:bg-green-800">
                + Stok Masuk
            </a>

            <a href="{{ route('inventory.create', ['type' => 'out']) }}"
               class="px-4 py-2.5 rounded-xl bg-red-700 text-white text-sm font-semibold hover:bg-red-800">
                − Stok Keluar
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">

        <form method="GET"
              action="{{ route('inventory.history') }}"
              class="flex flex-col md:flex-row gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama produk atau SKU..."
                   class="flex-1 rounded-xl border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">

            <select name="type"
                    class="w-full md:w-48 rounded-xl border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">

                <option value="">Semua Transaksi</option>

                <option value="in" @selected(request('type') === 'in')>
                    Stok Masuk
                </option>

                <option value="out" @selected(request('type') === 'out')>
                    Stok Keluar
                </option>

            </select>

            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#382921]">
                Filter
            </button>

            @if(request()->hasAny(['search', 'type']))
                <a href="{{ route('inventory.history') }}"
                   class="px-5 py-2.5 rounded-xl bg-gray-100 text-gray-600 text-sm font-semibold text-center hover:bg-gray-200">
                    Reset
                </a>
            @endif

        </form>

    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h2 class="font-bold text-[#49372F]">
                Daftar Transaksi Stok
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Total {{ $movements->total() }} transaksi tercatat.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-[#F8F5F1] text-[#49372F]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Produk</th>
                        <th class="px-5 py-4 font-semibold">Jenis</th>
                        <th class="px-5 py-4 font-semibold text-right">Jumlah</th>
                        <th class="px-5 py-4 font-semibold text-right">Stok Sebelum</th>
                        <th class="px-5 py-4 font-semibold text-right">Stok Sesudah</th>
                        <th class="px-5 py-4 font-semibold">Referensi</th>
                        <th class="px-5 py-4 font-semibold">Dibuat Oleh</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($movements as $movement)

                        <tr class="hover:bg-[#FCFAF8]">

                            {{-- TANGGAL --}}
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-800">
                                    {{ $movement->created_at->format('d/m/Y') }}
                                </div>

                                <div class="text-xs text-gray-400 mt-1">
                                    {{ $movement->created_at->format('H:i') }}
                                </div>
                            </td>

                            {{-- PRODUK --}}
                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-800">
                                    {{ $movement->product->name ?? 'Produk dihapus' }}
                                </div>

                                <div class="text-xs text-gray-400 mt-1">
                                    {{ $movement->product->sku ?? '-' }}
                                </div>
                            </td>

                            {{-- JENIS --}}
                            <td class="px-5 py-4">
                                @if($movement->type === 'in')
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        Stok Masuk
                                    </span>
                                @elseif($movement->type === 'out')
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Stok Keluar
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold">
                                        Penyesuaian
                                    </span>
                                @endif
                            </td>

                            {{-- JUMLAH --}}
                            <td class="px-5 py-4 text-right font-bold
                                {{ $movement->type === 'in' ? 'text-green-700' : 'text-red-700' }}">

                                {{ $movement->type === 'in' ? '+' : '-' }}{{ number_format((float) $movement->quantity, 3, ',', '.') }}

                                <span class="text-xs font-normal text-gray-400">
                                    {{ $movement->product->unit ?? '' }}
                                </span>
                            </td>

                            {{-- STOK SEBELUM --}}
                            <td class="px-5 py-4 text-right text-gray-600">
                                {{ number_format((float) $movement->stock_before, 3, ',', '.') }}
                            </td>

                            {{-- STOK SESUDAH --}}
                            <td class="px-5 py-4 text-right font-semibold text-gray-800">
                                {{ number_format((float) $movement->stock_after, 3, ',', '.') }}
                            </td>

                            {{-- REFERENSI --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $movement->reference_number ?: '-' }}
                            </td>

                            {{-- PEMBUAT --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $movement->creator->name ?? 'Sistem' }}
                            </td>

                        </tr>

                        @if($movement->notes)
                            <tr class="bg-gray-50/70">
                                <td colspan="8" class="px-5 py-2 text-xs text-gray-500">
                                    <span class="font-semibold">Keterangan:</span>
                                    {{ $movement->notes }}
                                </td>
                            </tr>
                        @endif

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <div class="text-4xl mb-3">📋</div>

                                <p class="font-semibold text-gray-600">
                                    Belum ada riwayat transaksi stok.
                                </p>

                                <p class="text-sm text-gray-400 mt-1">
                                    Transaksi stok masuk dan keluar akan tercatat di halaman ini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="p-5 border-t border-gray-100">
            {{ $movements->links() }}
        </div>

    </div>

</div>
</x-app-layout>
