<x-app-layout>
<div class="p-6 space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#49372F]">Manajemen Stok</h1>
            <p class="text-sm text-gray-500 mt-1">
                Pantau persediaan produk dan bahan operasional salon.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('inventory.create', ['type' => 'in']) }}"
               class="px-4 py-2.5 rounded-xl bg-green-700 text-white text-sm font-semibold hover:bg-green-800">
                + Stok Masuk
            </a>

            <a href="{{ route('inventory.create', ['type' => 'out']) }}"
               class="px-4 py-2.5 rounded-xl bg-red-700 text-white text-sm font-semibold hover:bg-red-800">
                − Stok Keluar
            </a>

            <a href="{{ route('inventory.history') }}"
               class="px-4 py-2.5 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#382921]">
                Riwayat Stok
            </a>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Produk</p>
                    <h2 class="text-3xl font-bold text-[#49372F] mt-2">
                        {{ number_format($totalProducts) }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#E8DCCB] flex items-center justify-center text-2xl">
                    📦
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Stok Menipis</p>
                    <h2 class="text-3xl font-bold text-amber-600 mt-2">
                        {{ number_format($lowStock) }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-2xl">
                    ⚠️
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Stok Habis</p>
                    <h2 class="text-3xl font-bold text-red-600 mt-2">
                        {{ number_format($emptyStock) }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center text-2xl">
                    🚫
                </div>
            </div>
        </div>

    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-[#49372F]">Daftar Persediaan</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Informasi stok produk dan bahan salon.
                    </p>
                </div>

                <form method="GET" action="{{ route('inventory.index') }}"
                      class="flex flex-col sm:flex-row gap-2">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, SKU, barcode..."
                           class="w-full sm:w-64 rounded-xl border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">

                    <select name="stock_status"
                            class="rounded-xl border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">
                        <option value="">Semua Stok</option>
                        <option value="low" @selected(request('stock_status') === 'low')>
                            Stok Menipis
                        </option>
                        <option value="available" @selected(request('stock_status') === 'available')>
                            Stok Aman
                        </option>
                    </select>

                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#382921]">
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'stock_status']))
                        <a href="{{ route('inventory.index') }}"
                           class="px-4 py-2 rounded-xl bg-gray-100 text-gray-600 text-sm text-center hover:bg-gray-200">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8F5F1] text-[#49372F]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Produk</th>
                        <th class="px-5 py-4 font-semibold">SKU</th>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 font-semibold">Jenis</th>
                        <th class="px-5 py-4 font-semibold text-right">Stok</th>
                        <th class="px-5 py-4 font-semibold text-right">Min. Stok</th>
                        <th class="px-5 py-4 font-semibold text-center">Status</th>
                        <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $product)
                        @php
                            $isEmpty = (float) $product->stock_quantity <= 0;
                            $isLow = !$isEmpty &&
                                (float) $product->stock_quantity <= (float) $product->minimum_stock;
                        @endphp

                        <tr class="hover:bg-[#FCFAF8]">

                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-800">
                                    {{ $product->name }}
                                </div>
                                <div class="text-xs text-gray-400 mt-1">
                                    {{ $product->barcode ?: 'Tanpa barcode' }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $product->sku }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $product->category->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($product->product_type === 'retail')
                                    <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-medium">
                                        Retail
                                    </span>
                                @elseif($product->product_type === 'material')
                                    <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 text-xs font-medium">
                                        Bahan Salon
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg bg-[#E8DCCB] text-[#49372F] text-xs font-medium">
                                        Keduanya
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right font-bold text-gray-800">
                                {{ number_format((float) $product->stock_quantity, 3, ',', '.') }}
                                <span class="text-xs font-normal text-gray-400">
                                    {{ $product->unit }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right text-gray-600">
                                {{ number_format((float) $product->minimum_stock, 3, ',', '.') }}
                                {{ $product->unit }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if($isEmpty)
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Habis
                                    </span>
                                @elseif($isLow)
                                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                        Menipis
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        Aman
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                <a href="{{ route('products.show', $product) }}"
                                   class="text-[#A88769] hover:text-[#49372F] font-semibold">
                                    Detail Produk
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <div class="text-4xl mb-3">📦</div>
                                <p class="font-semibold text-gray-600">
                                    Belum ada produk ditemukan.
                                </p>
                                <p class="text-sm text-gray-400 mt-1">
                                    Tambahkan produk terlebih dahulu melalui menu Produk.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="p-5 border-t border-gray-100">
            {{ $products->links() }}
        </div>

    </div>

</div>
</x-app-layout>
