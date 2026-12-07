
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-[#49372F]">
                Tambah Produk
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Tambahkan produk baru ke katalog Gween Salon
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Tombol Kembali --}}
            <div class="mb-6">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-[#49372F] hover:text-[#A88769]">
                    <span>&larr;</span>
                    Kembali ke Daftar Produk
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-[#E8DCCB] overflow-hidden">

                {{-- Header Form --}}
                <div class="bg-[#49372F] px-6 py-5">
                    <h3 class="text-lg font-semibold text-white">
                        Informasi Produk
                    </h3>
                    <p class="text-sm text-[#E8DCCB] mt-1">
                        Lengkapi informasi produk di bawah ini.
                    </p>
                </div>

                <form action="{{ route('products.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="p-6">

                    @csrf

                    {{-- Error Validasi --}}
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                            <p class="font-semibold text-red-700 mb-2">
                                Terdapat kesalahan:
                            </p>
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Kategori Produk --}}
                        <div>
                            <label for="product_category_id"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Kategori Produk <span class="text-red-500">*</span>
                            </label>

                            <select name="product_category_id"
                                    id="product_category_id"
                                    required
                                    class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">

                                <option value="">Pilih Kategori</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('product_category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('product_category_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nama Produk --}}
                        <div>
                            <label for="name"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Nama Produk <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   required
                                   maxlength="150"
                                   placeholder="Contoh: Shampoo Keratin 250 ml"
                                   class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">

                            @error('name')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Barcode --}}
                        <div>
                            <label for="barcode"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Barcode
                            </label>

                            <input type="text"
                                   name="barcode"
                                   id="barcode"
                                   value="{{ old('barcode') }}"
                                   maxlength="100"
                                   placeholder="Masukkan barcode jika tersedia"
                                   class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">

                            @error('barcode')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jenis Produk --}}
                        <div>
                            <label for="product_type"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Jenis Produk <span class="text-red-500">*</span>
                            </label>

                            <select name="product_type"
                                    id="product_type"
                                    required
                                    class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">

                                <option value="">Pilih Jenis Produk</option>
                                <option value="retail" {{ old('product_type') == 'retail' ? 'selected' : '' }}>
                                    Produk Dijual (Retail)
                                </option>
                                <option value="material" {{ old('product_type') == 'material' ? 'selected' : '' }}>
                                    Bahan Operasional Salon
                                </option>
                                <option value="both" {{ old('product_type') == 'both' ? 'selected' : '' }}>
                                    Dijual dan Bahan Operasional
                                </option>
                            </select>

                            @error('product_type')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Satuan --}}
                        <div>
                            <label for="unit"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Satuan <span class="text-red-500">*</span>
                            </label>

                            <select name="unit"
                                    id="unit"
                                    required
                                    class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">

                                <option value="">Pilih Satuan</option>

                                @foreach (['pcs', 'botol', 'tube', 'box', 'pack', 'ml', 'liter', 'gram', 'kg', 'set'] as $unit)
                                    <option value="{{ $unit }}"
                                        {{ old('unit') == $unit ? 'selected' : '' }}>
                                        {{ ucfirst($unit) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('unit')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Foto Produk --}}
                        <div class="md:col-span-2">
                            <label for="image"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Foto Produk
                            </label>

                            <div class="flex flex-col sm:flex-row gap-5 items-start">

                                <div class="w-32 h-32 rounded-xl border-2 border-dashed border-[#E8DCCB] bg-[#F8F5F1] flex items-center justify-center overflow-hidden">
                                    <img id="imagePreview"
                                         src=""
                                         alt="Pratinjau foto produk"
                                         class="hidden w-full h-full object-cover">

                                    <div id="imagePlaceholder"
                                         class="text-center text-gray-400">
                                        <div class="text-3xl mb-1">📦</div>
                                        <p class="text-xs">Pratinjau Foto</p>
                                    </div>
                                </div>

                                <div class="flex-1">
                                    <input type="file"
                                           name="image"
                                           id="image"
                                           accept=".jpg,.jpeg,.png,.webp"
                                           class="block w-full text-sm text-gray-600
                                                  file:mr-4 file:py-2 file:px-4
                                                  file:rounded-lg file:border-0
                                                  file:bg-[#E8DCCB] file:text-[#49372F]
                                                  file:font-medium hover:file:bg-[#D8C5AD]">

                                    <p class="text-xs text-gray-500 mt-2">
                                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                    </p>

                                    @error('image')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Harga Beli --}}
                        <div>
                            <label for="purchase_price"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Harga Beli / Modal <span class="text-red-500">*</span>
                            </label>

                            <input type="number"
                                   name="purchase_price"
                                   id="purchase_price"
                                   value="{{ old('purchase_price', 0) }}"
                                   min="0"
                                   step="0.01"
                                   required
                                   placeholder="0"
                                   class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">

                            @error('purchase_price')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Harga Jual --}}
                        <div>
                            <label for="selling_price"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Harga Jual
                            </label>

                            <input type="number"
                                   name="selling_price"
                                   id="selling_price"
                                   value="{{ old('selling_price') }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="0"
                                   class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">

                            <p class="text-xs text-gray-500 mt-1">
                                Wajib diisi untuk produk retail atau jenis both.
                            </p>

                            @error('selling_price')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Stok --}}
                        <div>
                            <label for="stock_quantity"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Stok Awal <span class="text-red-500">*</span>
                            </label>

                            <input type="number"
                                   name="stock_quantity"
                                   id="stock_quantity"
                                   value="{{ old('stock_quantity', 0) }}"
                                   min="0"
                                   step="0.001"
                                   required
                                   placeholder="0"
                                   class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">

                            @error('stock_quantity')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Minimum Stok --}}
                        <div>
                            <label for="minimum_stock"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Minimum Stok <span class="text-red-500">*</span>
                            </label>

                            <input type="number"
                                   name="minimum_stock"
                                   id="minimum_stock"
                                   value="{{ old('minimum_stock', 0) }}"
                                   min="0"
                                   step="0.001"
                                   required
                                   placeholder="0"
                                   class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">

                            @error('minimum_stock')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="md:col-span-2">
                            <label for="description"
                                   class="block text-sm font-medium text-[#49372F] mb-2">
                                Deskripsi Produk
                            </label>

                            <textarea name="description"
                                      id="description"
                                      rows="4"
                                      placeholder="Masukkan deskripsi atau keterangan produk..."
                                      class="w-full rounded-xl border-[#E8DCCB] focus:border-[#A88769] focus:ring-[#A88769]">{{ old('description') }}</textarea>

                            @error('description')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-[#E8DCCB]">

                        <a href="{{ route('products.index') }}"
                           class="px-6 py-3 rounded-xl border border-[#E8DCCB] text-[#49372F] font-medium text-center hover:bg-[#F8F5F1]">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-6 py-3 rounded-xl bg-[#49372F] text-white font-medium hover:bg-[#60483D]">
                            Simpan Produk
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Preview Foto --}}
    <script>
        document.getElementById('image').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('imagePlaceholder');

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                preview.src = '';
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        });
    </script>
</x-app-layout>
