
<x-app-layout>
    <div class="p-6 space-y-6">

        <div>
            <a href="{{ route('product-categories.index') }}"
               class="text-sm text-[#A88769] hover:underline">
                ← Kembali ke Kategori Produk
            </a>

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mt-3">
                <div>
                    <h1 class="text-2xl font-bold text-[#49372F]">
                        {{ $productCategory->name }}
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Detail informasi kategori produk.
                    </p>
                </div>

                <a href="{{ route('product-categories.edit', $productCategory) }}"
                   class="inline-flex justify-center px-5 py-3 rounded-xl bg-[#49372F] text-white text-sm hover:bg-[#60483D]">
                    Edit Kategori
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="bg-white rounded-2xl border border-[#E8DCCB] p-5">
                <p class="text-sm text-gray-500">Nama Kategori</p>
                <h2 class="font-bold text-lg text-[#49372F] mt-2">
                    {{ $productCategory->name }}
                </h2>
            </div>

            <div class="bg-white rounded-2xl border border-[#E8DCCB] p-5">
                <p class="text-sm text-gray-500">Jumlah Produk</p>
                <h2 class="font-bold text-2xl text-[#49372F] mt-2">
                    {{ $productCategory->products->count() }}
                </h2>
            </div>

            <div class="bg-white rounded-2xl border border-[#E8DCCB] p-5">
                <p class="text-sm text-gray-500">Status</p>

                <div class="mt-2">
                    @if ($productCategory->is_active)
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                            Aktif
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                            Nonaktif
                        </span>
                    @endif
                </div>
            </div>

        </div>

        <div class="bg-white rounded-2xl border border-[#E8DCCB] p-6">
            <h2 class="font-semibold text-[#49372F] mb-3">
                Deskripsi Kategori
            </h2>

            <p class="text-sm text-gray-600">
                {{ $productCategory->description ?: 'Tidak ada deskripsi.' }}
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E8DCCB] overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="font-semibold text-[#49372F]">
                    Produk dalam Kategori Ini
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-[#F8F5F1] text-[#49372F]">
                        <tr>
                            <th class="px-5 py-4">SKU</th>
                            <th class="px-5 py-4">Nama Produk</th>
                            <th class="px-5 py-4">Jenis</th>
                            <th class="px-5 py-4 text-right">Stok</th>
                            <th class="px-5 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($productCategory->products as $product)
                            <tr>
                                <td class="px-5 py-4 text-gray-500">
                                    {{ $product->sku }}
                                </td>

                                <td class="px-5 py-4 font-medium text-[#49372F]">
                                    {{ $product->name }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ ucfirst($product->product_type) }}
                                </td>

                                <td class="px-5 py-4 text-right">
                                    {{ number_format((float) $product->stock_quantity, 3, ',', '.') }}
                                    {{ $product->unit }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                    Belum ada produk dalam kategori ini.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>

    </div>
</x-app-layout>
