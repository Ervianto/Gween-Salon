
<x-app-layout>
<div class="p-6 space-y-6">

    {{-- HEADER --}}
    <div>
        <a href="{{ route('inventory.index') }}"
           class="text-sm text-[#A88769] hover:text-[#49372F] font-semibold">
            ← Kembali ke Manajemen Stok
        </a>

        <h1 class="text-2xl font-bold text-[#49372F] mt-3">
            {{ $type === 'in' ? 'Stok Masuk' : 'Stok Keluar' }}
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            {{ $type === 'in'
                ? 'Catat penambahan persediaan produk atau bahan salon.'
                : 'Catat pengurangan persediaan produk atau bahan salon.' }}
        </p>
    </div>

    {{-- ERROR VALIDATION --}}
    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
            <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 max-w-3xl">

        <form action="{{ route('inventory.store') }}" method="POST" class="space-y-5">
            @csrf

            <input type="hidden" name="type" value="{{ $type }}">

            {{-- PRODUK --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih Produk <span class="text-red-500">*</span>
                </label>

                <select name="product_id"
                        id="product_id"
                        required
                        class="w-full rounded-xl border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">

                    <option value="">-- Pilih Produk --</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                                data-stock="{{ $product->stock_quantity }}"
                                data-unit="{{ $product->unit }}"
                                data-price="{{ $product->purchase_price }}"
                                @selected(old('product_id') == $product->id)>
                            {{ $product->name }} ({{ $product->sku }})
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- STOK SAAT INI --}}
            <div id="stock-information"
                 class="hidden rounded-xl bg-[#F8F5F1] border border-[#E8DCCB] p-4">

                <p class="text-sm text-gray-500">Stok tersedia saat ini</p>

                <p class="text-2xl font-bold text-[#49372F] mt-1">
                    <span id="current-stock">0</span>
                    <span id="product-unit" class="text-sm font-normal"></span>
                </p>

            </div>

            {{-- JUMLAH --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Jumlah Stok <span class="text-red-500">*</span>
                </label>

                <input type="number"
                       name="quantity"
                       value="{{ old('quantity') }}"
                       required
                       min="0.001"
                       step="0.001"
                       placeholder="Contoh: 10"
                       class="w-full rounded-xl border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">

                <p class="text-xs text-gray-400 mt-1">
                    Gunakan maksimal 3 angka di belakang koma.
                </p>
            </div>

            {{-- HARGA MODAL --}}
            @if($type === 'in')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Harga Modal per Unit
                    </label>

                    <input type="number"
                           name="unit_cost"
                           id="unit_cost"
                           value="{{ old('unit_cost') }}"
                           min="0"
                           step="0.01"
                           placeholder="Contoh: 75000"
                           class="w-full rounded-xl border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">

                    <p class="text-xs text-gray-400 mt-1">
                        Opsional. Isi jika terdapat pembelian stok baru.
                    </p>
                </div>
            @endif

            {{-- NOMOR REFERENSI --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nomor Referensi
                </label>

                <input type="text"
                       name="reference_number"
                       value="{{ old('reference_number') }}"
                       maxlength="100"
                       placeholder="Contoh: INV-001 atau NOTA-001"
                       class="w-full rounded-xl border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">
            </div>

            {{-- KETERANGAN --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Keterangan
                </label>

                <textarea name="notes"
                          rows="4"
                          placeholder="Tambahkan keterangan transaksi..."
                          class="w-full rounded-xl border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">{{ old('notes') }}</textarea>
            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-3 border-t border-gray-100">

                <button type="submit"
                        class="px-6 py-3 rounded-xl text-white text-sm font-semibold
                        {{ $type === 'in'
                            ? 'bg-green-700 hover:bg-green-800'
                            : 'bg-red-700 hover:bg-red-800' }}">
                    {{ $type === 'in' ? 'Simpan Stok Masuk' : 'Simpan Stok Keluar' }}
                </button>

                <a href="{{ route('inventory.index') }}"
                   class="px-6 py-3 rounded-xl bg-gray-100 text-gray-600 text-sm font-semibold text-center hover:bg-gray-200">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const productSelect = document.getElementById('product_id');
    const stockInformation = document.getElementById('stock-information');
    const currentStock = document.getElementById('current-stock');
    const productUnit = document.getElementById('product-unit');
    const unitCost = document.getElementById('unit_cost');

    function updateProductInformation() {
        const selectedOption = productSelect.options[productSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            stockInformation.classList.add('hidden');
            return;
        }

        const stock = parseFloat(selectedOption.dataset.stock || 0);
        const unit = selectedOption.dataset.unit || '';

        currentStock.textContent = stock.toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 3
        });

        productUnit.textContent = unit;
        stockInformation.classList.remove('hidden');

        if (unitCost && !unitCost.value) {
            unitCost.value = selectedOption.dataset.price || '';
        }
    }

    productSelect.addEventListener('change', updateProductInformation);

    updateProductInformation();
});
</script>
</x-app-layout>
