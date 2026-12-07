
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-[#49372F]">
                    Manajemen Produk
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola produk retail dan bahan operasional Gween Salon
                </p>
            </div>

            <a href="{{ route('products.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-[#49372F] text-white rounded-xl font-medium hover:bg-[#60483D]">
                <span class="text-lg">+</span>
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                {{-- Total Produk --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E8DCCB]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Produk</p>
                            <h3 class="text-2xl font-bold text-[#49372F] mt-2">
                                {{ number_format($totalProducts) }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-[#F3EADF] flex items-center justify-center text-2xl">
                            📦
                        </div>
                    </div>
                </div>

                {{-- Produk Retail --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E8DCCB]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Produk Dijual</p>
                            <h3 class="text-2xl font-bold text-[#49372F] mt-2">
                                {{ number_format($retailProducts) }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl">
                            🛍️
                        </div>
                    </div>
                </div>

                {{-- Bahan Operasional --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E8DCCB]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Bahan Operasional</p>
                            <h3 class="text-2xl font-bold text-[#49372F] mt-2">
                                {{ number_format($materialProducts) }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl">
                            🧴
                        </div>
                    </div>
                </div>

                {{-- Stok Menipis --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#E8DCCB]">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Stok Menipis</p>
                            <h3 class="text-2xl font-bold text-red-600 mt-2">
                                {{ number_format($lowStockProducts) }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                            ⚠️
                        </div>
                    </div>
                </div>

            </div>

            {{-- Tabel Produk --}}
            <div class="bg-white rounded-2xl shadow-sm border border-[#E8DCCB] overflow-hidden">

                <div class="px-6 py-5 border-b border-[#E8DCCB]">
                    <h3 class="text-lg font-semibold text-[#49372F]">
                        Daftar Produk
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Daftar seluruh produk yang terdaftar di Gween Salon.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#F8F5F1] text-[#49372F]">
                            <tr>
                                <th class="px-5 py-4 font-semibold">No.</th>
                                <th class="px-5 py-4 font-semibold">Foto</th>
                                <th class="px-5 py-4 font-semibold">SKU / Produk</th>
                                <th class="px-5 py-4 font-semibold">Kategori</th>
                                <th class="px-5 py-4 font-semibold">Jenis</th>
                                <th class="px-5 py-4 font-semibold">Harga Modal</th>
                                <th class="px-5 py-4 font-semibold">Harga Jual</th>
                                <th class="px-5 py-4 font-semibold">Stok</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                                <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#F0E9E0]">

                            @forelse ($products as $product)
                                <tr class="hover:bg-[#FCFAF8]">

                                    {{-- Nomor --}}
                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $products->firstItem() + $loop->index }}
                                    </td>

                                    {{-- Foto Produk --}}
                                    <td class="px-5 py-4">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-14 h-14 rounded-xl object-cover border border-[#E8DCCB]">
                                        @else
                                            <div class="w-14 h-14 rounded-xl bg-[#F8F5F1] border border-[#E8DCCB] flex items-center justify-center text-2xl">
                                                📦
                                            </div>
                                        @endif
                                    </td>

                                    {{-- SKU dan Nama --}}
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-[#49372F]">
                                            {{ $product->name }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $product->sku }}
                                        </p>

                                        @if ($product->barcode)
                                            <p class="text-xs text-gray-400 mt-1">
                                                Barcode: {{ $product->barcode }}
                                            </p>
                                        @endif
                                    </td>

                                    {{-- Kategori --}}
                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $product->category->name ?? '-' }}
                                    </td>

                                    {{-- Jenis Produk --}}
                                    <td class="px-5 py-4">
                                        @if ($product->product_type === 'retail')
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                                Retail
                                            </span>
                                        @elseif ($product->product_type === 'material')
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                                Material
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">
                                                Retail & Material
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Harga Modal --}}
                                    <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                                        Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                                    </td>

                                    {{-- Harga Jual --}}
                                    <td class="px-5 py-4 text-gray-600 whitespace-nowrap">
                                        @if ($product->selling_price !== null)
                                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    {{-- Stok --}}
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-[#49372F]">
                                            {{ rtrim(rtrim(number_format($product->stock_quantity, 3, ',', '.'), '0'), ',') }}
                                            {{ $product->unit }}
                                        </p>

                                        @if ($product->isLowStock())
                                            <span class="text-xs text-red-600 font-medium">
                                                Stok menipis
                                            </span>
                                        @else
                                            <span class="text-xs text-green-600">
                                                Stok aman
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-5 py-4">
                                        @if ($product->is_active)
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('products.show', $product) }}"
                                               title="Detail"
                                               class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">
                                                Detail
                                            </a>

                                            <a href="{{ route('products.edit', $product) }}"
                                               title="Edit"
                                               class="px-3 py-2 rounded-lg bg-[#F3EADF] text-[#49372F] hover:bg-[#E8DCCB]">
                                                Edit
                                            </a>

                                            <form action="{{ route('products.toggle-status', $product) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin {{ $product->is_active ? 'menonaktifkan' : 'mengaktifkan' }} produk ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-3 py-2 rounded-lg {{ $product->is_active ? 'bg-orange-50 text-orange-700 hover:bg-orange-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
                                                    {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="10"
                                        class="px-5 py-12 text-center text-gray-500">
                                        <div class="text-4xl mb-3">📦</div>
                                        <p class="font-medium text-[#49372F]">
                                            Belum ada produk
                                        </p>
                                        <p class="text-sm mt-1">
                                            Silakan tambahkan produk pertama Anda.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($products->hasPages())
                    <div class="px-6 py-4 border-t border-[#E8DCCB]">
                        {{ $products->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
