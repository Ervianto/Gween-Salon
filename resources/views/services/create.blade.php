
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Layanan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Tambahkan layanan baru ke katalog Gween Salon.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('services.store') }}" method="POST">
                @csrf

                {{-- INFORMASI LAYANAN --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="text-base font-semibold text-gray-800 mb-5">
                        Informasi Layanan
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Kategori Layanan <span class="text-red-500">*</span>
                            </label>

                            <select name="service_category_id"
                                    class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                                    required>
                                <option value="">Pilih kategori</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('service_category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('service_category_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Layanan <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Hair Spa"
                                   class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                                   required>

                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Durasi Pengerjaan (Menit) <span class="text-red-500">*</span>
                            </label>

                            <input type="number"
                                   name="duration_minutes"
                                   value="{{ old('duration_minutes', 60) }}"
                                   min="1"
                                   class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                                   required>

                            @error('duration_minutes')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- PENGATURAN KOMISI --}}
                        <div class="md:col-span-2">
                            <div class="rounded-xl border border-[#E8DCCB] bg-[#FAF7F2] p-5">

                                <div class="mb-4">
                                    <h4 class="font-semibold text-[#49372F]">
                                        Pengaturan Komisi Stylist
                                    </h4>

                                    <p class="text-sm text-[#6E5A4F] mt-1">
                                        Tentukan persentase komisi yang diterima stylist dari layanan ini.
                                    </p>
                                </div>

                                <input type="hidden"
                                       name="commission_type"
                                       value="percentage">

                                <div class="max-w-xs">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Persentase Komisi <span class="text-red-500">*</span>
                                    </label>

                                    <div class="relative">
                                        <input type="number"
                                               name="commission_value"
                                               value="{{ old('commission_value', 10) }}"
                                               min="5"
                                               max="20"
                                               step="0.01"
                                               placeholder="Contoh: 10"
                                               class="w-full pr-10 rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                                               required>

                                        <span class="absolute right-3 top-2.5 text-gray-500">
                                            %
                                        </span>
                                    </div>

                                    @error('commission_value')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror

                                    <p class="text-xs text-gray-500 mt-2">
                                        Minimal 5% dan maksimal 20%.
                                    </p>
                                </div>

                                <div class="mt-4 rounded-lg bg-white border border-[#E8DCCB] p-3">
                                    <p class="text-xs text-[#6E5A4F] leading-relaxed">
                                        <strong>Informasi:</strong>
                                        Komisi dihitung dari harga layanan setelah diskon.
                                        Jika layanan dikerjakan oleh beberapa stylist,
                                        total komisi akan dibagi rata kepada stylist yang bertugas.
                                    </p>
                                </div>

                            </div>
                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Deskripsi
                            </label>

                            <textarea name="description"
                                      rows="3"
                                      placeholder="Deskripsi layanan..."
                                      class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">{{ old('description') }}</textarea>

                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- PENGATURAN HARGA --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">

                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-800">
                            Pengaturan Harga Layanan
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Pilih model harga sesuai karakteristik layanan.
                        </p>
                    </div>

                    {{-- PILIH MODEL HARGA --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Model Harga <span class="text-red-500">*</span>
                        </label>

                        <select name="pricing_type"
                                id="pricing_type"
                                class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                                required>

                            <option value="hair_length"
                                {{ old('pricing_type', 'hair_length') == 'hair_length' ? 'selected' : '' }}>
                                Berdasarkan Panjang Rambut
                            </option>

                            <option value="custom"
                                {{ old('pricing_type') == 'custom' ? 'selected' : '' }}>
                                Harga Khusus (Tanpa Variasi Panjang Rambut)
                            </option>

                        </select>

                        @error('pricing_type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        <p class="text-xs text-gray-500 mt-2">
                            Gunakan model panjang rambut untuk hair treatment dan layanan sejenis.
                            Gunakan harga khusus untuk tato, nail art, sulam alis, dan layanan lainnya.
                        </p>
                    </div>

                    {{-- MODEL HARGA PANJANG RAMBUT --}}
                    <div id="hairLengthPricing" class="space-y-7">

                        @php
                            $tiers = [
                                'owner' => 'Owner',
                                'stylist' => 'Stylist',
                            ];

                            $lengths = [
                                'short' => 'Pendek',
                                'medium' => 'Sedang',
                                'long' => 'Panjang',
                            ];
                        @endphp

                        @foreach ($tiers as $tierKey => $tierLabel)
                            <div>
                                <h4 class="font-semibold text-[#49372F] mb-3">
                                    Harga {{ $tierLabel }}
                                </h4>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                                    @foreach ($lengths as $lengthKey => $lengthLabel)
                                        @php
                                            $fieldKey = $tierKey . '_' . $lengthKey;
                                        @endphp

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Rambut {{ $lengthLabel }}
                                            </label>

                                            <div class="relative">
                                                <span class="absolute left-3 top-2.5 text-sm text-gray-400">
                                                    Rp
                                                </span>

                                                <input type="number"
                                                       name="prices[{{ $fieldKey }}][price]"
                                                       value="{{ old('prices.'.$fieldKey.'.price', 0) }}"
                                                       min="0"
                                                       step="1000"
                                                       data-price-input
                                                       class="w-full pl-10 rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                                                       required>

                                            </div>

                                            <input type="hidden"
                                                   name="prices[{{ $fieldKey }}][price_tier]"
                                                   value="{{ $tierKey }}"
                                                   data-price-input>

                                            <input type="hidden"
                                                   name="prices[{{ $fieldKey }}][hair_length]"
                                                   value="{{ $lengthKey }}"
                                                   data-price-input>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        @endforeach

                    </div>

                    {{-- MODEL HARGA KHUSUS --}}
                    <div id="customPricing" class="hidden">

                        <div class="mb-4">
                            <h4 class="font-semibold text-[#49372F]">
                                Harga Khusus Layanan
                            </h4>

                            <p class="text-sm text-gray-500 mt-1">
                                Tentukan satu harga untuk Owner dan satu harga untuk Stylist.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- HARGA OWNER --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Harga Owner <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <span class="absolute left-3 top-2.5 text-sm text-gray-400">
                                        Rp
                                    </span>

                                    <input type="number"
                                           name="prices[owner][price]"
                                           value="{{ old('prices.owner.price', 0) }}"
                                           min="0"
                                           step="1000"
                                           data-price-input
                                           class="w-full pl-10 rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                                           required>
                                </div>

                                <input type="hidden"
                                       name="prices[owner][price_tier]"
                                       value="owner"
                                       data-price-input>

                                <input type="hidden"
                                       name="prices[owner][hair_length]"
                                       value="none"
                                       data-price-input>
                            </div>

                            {{-- HARGA STYLIST --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Harga Stylist <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <span class="absolute left-3 top-2.5 text-sm text-gray-400">
                                        Rp
                                    </span>

                                    <input type="number"
                                           name="prices[stylist][price]"
                                           value="{{ old('prices.stylist.price', 0) }}"
                                           min="0"
                                           step="1000"
                                           data-price-input
                                           class="w-full pl-10 rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                                           required>
                                </div>

                                <input type="hidden"
                                       name="prices[stylist][price_tier]"
                                       value="stylist"
                                       data-price-input>

                                <input type="hidden"
                                       name="prices[stylist][hair_length]"
                                       value="none"
                                       data-price-input>
                            </div>

                        </div>
                    </div>

                    @if ($errors->has('prices') || $errors->has('prices.*.price'))
                        <p class="text-red-500 text-sm mt-3">
                            Periksa kembali pengaturan harga layanan.
                        </p>
                    @endif

                </div>

                {{-- BUTTON --}}
                <div class="flex items-center justify-between">
                    <a href="{{ route('services.index') }}"
                       class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                        Kembali
                    </a>

                    <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-[#49372F] text-white hover:bg-[#60483D] transition">
                        Simpan Layanan
                    </button>
                </div>

            </form>

        </div>
    </div>

    {{-- JAVASCRIPT MODEL HARGA --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pricingType = document.getElementById('pricing_type');
            const hairLengthPricing = document.getElementById('hairLengthPricing');
            const customPricing = document.getElementById('customPricing');

            function updatePricingForm() {
                const selectedType = pricingType.value;

                const isHairLength = selectedType === 'hair_length';

                hairLengthPricing.classList.toggle('hidden', !isHairLength);
                customPricing.classList.toggle('hidden', isHairLength);

                // Input pada bagian tersembunyi dinonaktifkan
                // agar tidak ikut dikirim ke controller.
                hairLengthPricing.querySelectorAll('[data-price-input]')
                    .forEach(function (input) {
                        input.disabled = !isHairLength;
                    });

                customPricing.querySelectorAll('[data-price-input]')
                    .forEach(function (input) {
                        input.disabled = isHairLength;
                    });
            }

            pricingType.addEventListener('change', updatePricingForm);

            // Atur tampilan awal berdasarkan pilihan model harga.
            updatePricingForm();
        });
    </script>

</x-app-layout>
