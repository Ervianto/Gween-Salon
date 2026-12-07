<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Detail Produk
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Informasi lengkap produk Gween Salon
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Navigasi --}}
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('products.index') }}"
                   style="background-color: #FFFFFF; color: #3B2A23; border-color: #C8B6A6;"
                   class="inline-flex items-center justify-center rounded-xl border border-[#C8B6A6] bg-white px-5 py-2.5 text-sm font-semibold text-[#3B2A23] shadow-2xs transition hover:bg-[#F8F4EF]">
                    &larr; Kembali ke Daftar Produk
                </a>

                <a href="{{ route('products.edit', $product) }}"
                   style="background-color: #5B392B; color: #FFFFFF;"
                   class="inline-flex items-center justify-center rounded-xl bg-[#5B392B] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#43291F]">
                    Edit Produk
                </a>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#DFD2C5] bg-white shadow-sm">

                {{-- Header --}}
                <div style="background-color: #5B392B;" class="bg-[#5B392B] px-6 py-5">
                    <h3 class="text-lg font-bold text-white">
                        {{ $product->name }}
                    </h3>
                    <p class="mt-1 text-sm text-[#EFE5DA]">
                        Kode Produk: {{ $product->sku }}
                    </p>
                </div>

                <div class="p-6">

                    {{-- Foto dan Informasi Utama --}}
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-12">

                        <div class="md:col-span-4">
                            <p class="mb-2.5 text-sm font-semibold text-[#3B2A23]">
                                Foto Produk
                            </p>

                            <div style="width: 160px; height: 160px; min-width: 160px; min-height: 160px; overflow: hidden; border-radius: 16px; border: 1px solid #DFD2C5; background-color: #FCF9F6; display: flex; align-items: center; justify-content: center;">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         style="width: 160px; height: 160px; max-width: 160px; max-height: 160px; object-fit: cover; display: block;">
                                @else
                                    <div style="text-align: center; color: #8A7467;">
                                        <div style="font-size: 32px; line-height: 1.2; margin-bottom: 4px;">📦</div>
                                        <p style="font-size: 12px; font-weight: 500;">Belum ada foto produk</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="md:col-span-8">
                            <h4 class="mb-4 text-base font-bold text-[#3B2A23]">
                                Informasi Produk
                            </h4>

                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">

                                <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-3.5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Nama Produk</p>
                                    <p class="mt-1 text-sm font-semibold text-[#2E1F18]">
                                        {{ $product->name }}
                                    </p>
                                </div>

                                <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-3.5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">SKU</p>
                                    <p class="mt-1 text-sm font-semibold text-[#2E1F18]">
                                        {{ $product->sku }}
                                    </p>
                                </div>

                                <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-3.5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Kategori</p>
                                    <p class="mt-1 text-sm font-semibold text-[#2E1F18]">
                                        {{ $product->category->name ?? '-' }}
                                    </p>
                                </div>

                                <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-3.5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Barcode</p>
                                    <p class="mt-1 text-sm font-semibold text-[#2E1F18]">
                                        {{ $product->barcode ?: '-' }}
                                    </p>
                                </div>

                                <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-3.5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Jenis Produk</p>
                                    <p class="mt-1 text-sm font-semibold text-[#2E1F18]">
                                        @if ($product->product_type === 'retail')
                                            Retail
                                        @elseif ($product->product_type === 'material')
                                            Bahan Operasional
                                        @else
                                            Retail & Bahan Operasional
                                        @endif
                                    </p>
                                </div>

                                <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-3.5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Satuan</p>
                                    <p class="mt-1 text-sm font-semibold text-[#2E1F18]">
                                        {{ ucfirst($product->unit) }}
                                    </p>
                                </div>

                                <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-3.5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Status</p>
                                    <div class="mt-1.5">
                                        @if ($product->is_active)
                                            <span style="background-color: #DCFCE7; color: #166534;"
                                                  class="inline-flex items-center rounded-full border border-emerald-300 bg-emerald-100 px-3 py-0.5 text-xs font-bold text-emerald-800">
                                                Aktif
                                            </span>
                                        @else
                                            <span style="background-color: #F3F4F6; color: #374151;"
                                                  class="inline-flex items-center rounded-full border border-gray-300 bg-gray-100 px-3 py-0.5 text-xs font-bold text-gray-700">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-3.5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Tanggal Dibuat</p>
                                    <p class="mt-1 text-sm font-semibold text-[#2E1F18]">
                                        {{ $product->created_at?->format('d/m/Y H:i') ?? '-' }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="my-7 border-t border-[#EDE4DA]"></div>

                    {{-- Informasi Harga --}}
                    <h4 class="mb-4 text-base font-bold text-[#3B2A23]">
                        Informasi Harga
                    </h4>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">
                                Harga Beli / Modal
                            </p>
                            <p class="mt-1.5 text-xl font-bold text-[#2E1F18]">
                                Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">
                                Harga Jual
                            </p>
                            <p class="mt-1.5 text-xl font-bold text-[#2E1F18]">
                                @if ($product->selling_price !== null)
                                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>

                    </div>

                    <div class="my-7 border-t border-[#EDE4DA]"></div>

                    {{-- Informasi Stok --}}
                    <h4 class="mb-4 text-base font-bold text-[#3B2A23]">
                        Informasi Persediaan
                    </h4>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Stok Saat Ini</p>
                            <p class="mt-1.5 text-xl font-bold text-[#2E1F18]">
                                {{ rtrim(rtrim(number_format($product->stock_quantity, 3, ',', '.'), '0'), ',') }}
                                {{ $product->unit }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Minimum Stok</p>
                            <p class="mt-1.5 text-xl font-bold text-[#2E1F18]">
                                {{ rtrim(rtrim(number_format($product->minimum_stock, 3, ',', '.'), '0'), ',') }}
                                {{ $product->unit }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-4">
                        @if ($product->isLowStock())
                            <div class="rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm font-medium text-rose-800">
                                ⚠️ Stok produk mencapai atau berada di bawah batas minimum. Segera lakukan pengadaan.
                            </div>
                        @else
                            <div class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                                ✓ Stok produk masih dalam kondisi aman.
                            </div>
                        @endif
                    </div>

                    {{-- Deskripsi --}}
                    <div class="my-7 border-t border-[#EDE4DA]"></div>

                    <h4 class="mb-3 text-base font-bold text-[#3B2A23]">
                        Deskripsi Produk
                    </h4>

                    <div class="whitespace-pre-line rounded-xl border border-[#EDE4DA] bg-[#FCF9F6] p-4 text-sm text-[#3B2A23]">
                        {{ $product->description ?: 'Belum ada deskripsi produk.' }}
                    </div>

                    {{-- Tombol --}}
                    <div class="mt-7 flex justify-end border-t border-[#EDE4DA] pt-5">
                        <a href="{{ route('products.edit', $product) }}"
                           style="background-color: #5B392B; color: #FFFFFF;"
                           class="inline-flex items-center justify-center rounded-xl bg-[#5B392B] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#43291F]">
                            Edit Produk
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>