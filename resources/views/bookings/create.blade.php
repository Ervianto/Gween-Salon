
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Tambah Booking & Walk-In
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Catat reservasi atau pelanggan yang datang langsung ke salon
                </p>
            </div>

            <a href="{{ route('bookings.index') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-[#D6C3AD] text-[#49372F] text-sm font-semibold hover:bg-[#FAF7F2]">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold mb-2">Periksa kembali data berikut:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('bookings.store') }}" id="bookingForm">
            @csrf

            {{-- INFORMASI BOOKING --}}
            <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6">
                <div class="mb-5">
                    <h3 class="text-lg font-bold text-[#49372F]">Informasi Kunjungan</h3>
                    <p class="text-sm text-[#8B786B] mt-1">
                        Tentukan jenis kunjungan dan jadwal pelanggan
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Jenis Kunjungan <span class="text-red-500">*</span>
                        </label>

                        <select name="booking_type" id="booking_type"
                            class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]">
                            <option value="booking" {{ old('booking_type', 'booking') == 'booking' ? 'selected' : '' }}>
                                Booking / Reservasi
                            </option>
                            <option value="walk_in" {{ old('booking_type') == 'walk_in' ? 'selected' : '' }}>
                                Walk-In / Datang Langsung
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Tanggal Kunjungan <span class="text-red-500">*</span>
                        </label>

                        <input type="date" name="booking_date"
                            value="{{ old('booking_date', request('date', now()->toDateString())) }}"
                            min="{{ now()->toDateString() }}"
                            required
                            class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Jam Mulai <span class="text-red-500">*</span>
                        </label>

                        <input type="time" name="start_time"
                            value="{{ old('start_time', now()->format('H:i')) }}"
                            required
                            class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Pelanggan Terdaftar
                        </label>

                        <select name="customer_id" id="customer_id"
                            class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]">
                            <option value="">Pelanggan umum / tidak dicatat</option>

                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    data-name="{{ $customer->name }}"
                                    data-phone="{{ $customer->phone }}"
                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                    @if ($customer->phone)
                                        - {{ $customer->phone }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        <p class="text-xs text-[#9B897C] mt-1">
                            Tidak wajib memilih pelanggan terdaftar.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Nama Pelanggan
                        </label>

                        <input type="text" name="customer_name" id="customer_name"
                            value="{{ old('customer_name') }}"
                            placeholder="Nama pelanggan (opsional)"
                            class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Nomor WhatsApp
                        </label>

                        <input type="text" name="customer_phone" id="customer_phone"
                            value="{{ old('customer_phone') }}"
                            placeholder="08xxxxxxxxxx"
                            class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Catatan Kunjungan
                        </label>

                        <textarea name="notes" rows="3"
                            placeholder="Catatan tambahan jika ada..."
                            class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- DAFTAR LAYANAN --}}
            <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6 mt-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-[#49372F]">Layanan yang Dipilih</h3>
                        <p class="text-sm text-[#8B786B] mt-1">
                            Tambahkan satu atau beberapa layanan beserta stylist
                        </p>
                    </div>

                    <button type="button" id="addService"
                        class="px-4 py-2 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#3B2A23]">
                        + Tambah Layanan
                    </button>
                </div>

                <div id="serviceContainer" class="space-y-5">

                    <div class="service-item rounded-xl border border-[#E5D8CA] bg-[#FAF7F2] p-5"
                        data-index="0">

                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-bold text-[#49372F] service-number">
                                Layanan 1
                            </h4>

                            <button type="button"
                                class="remove-service text-sm text-red-500 hover:text-red-700 hidden">
                                Hapus
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- PILIH LAYANAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                    Pilih Layanan <span class="text-red-500">*</span>
                                </label>

                                <select name="items[0][service_id]"
                                    class="service-select w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]"
                                    required>
                                    <option value="">-- Pilih Layanan --</option>

                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}"
                                            data-duration="{{ $service->duration_minutes }}"
                                            data-pricing-type="{{ $service->pricing_type }}">
                                            {{ $service->name }}
                                            ({{ $service->category->name ?? 'Umum' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- PILIH HARGA --}}
                            <div>
                                <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                    Harga Layanan <span class="text-red-500">*</span>
                                </label>

                                <select name="items[0][service_price_id]"
                                    class="price-select w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]"
                                    required disabled>
                                    <option value="">Pilih layanan terlebih dahulu</option>
                                </select>
                            </div>

                            {{-- JUMLAH --}}
                            <div>
                                <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                    Jumlah <span class="text-red-500">*</span>
                                </label>

                                <input type="number" name="items[0][quantity]"
                                    value="1" min="1" max="20" required
                                    class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]">
                            </div>

                            {{-- STYLIST --}}
                            <div>
                                <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                    Stylist <span class="text-red-500">*</span>
                                </label>

                                <select name="items[0][employee_ids][]"
                                    class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]"
                                    multiple required size="3">
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">
                                            {{ $employee->user->name ?? $employee->employee_code }}
                                        </option>
                                    @endforeach
                                </select>

                                <p class="text-xs text-[#9B897C] mt-1">
                                    Gunakan Ctrl (Windows) untuk memilih beberapa stylist.
                                </p>
                            </div>

                            {{-- CATATAN LAYANAN --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                    Catatan Layanan
                                </label>

                                <textarea name="items[0][notes]" rows="2"
                                    placeholder="Catatan khusus layanan..."
                                    class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769]"></textarea>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="mt-5 rounded-xl bg-[#F5EEE5] p-4">
                    <p class="text-sm text-[#6E5A4F]">
                        <strong>Catatan:</strong> Harga dan durasi layanan akan mengikuti data master layanan.
                        Pemilihan beberapa stylist pada satu layanan diperbolehkan.
                        Untuk layanan Custom, pilihan harga hanya Owner dan Stylist tanpa panjang rambut.
                    </p>
                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 mt-6">
                <a href="{{ route('bookings.index') }}"
                    class="px-6 py-3 rounded-xl border border-[#D6C3AD] text-[#49372F] font-semibold text-center hover:bg-white">
                    Batal
                </a>

                <button type="submit"
                    class="px-6 py-3 rounded-xl bg-[#49372F] text-white font-semibold hover:bg-[#3B2A23]">
                    Simpan Booking
                </button>
            </div>

        </form>
    </div>

    {{-- TEMPLATE DATA HARGA --}}
    <div id="priceOptionsTemplate" class="hidden">
        @foreach ($services as $service)
            @foreach ($service->prices as $price)
                <option value="{{ $price->id }}"
                    data-service="{{ $service->id }}"
                    data-tier="{{ $price->price_tier }}"
                    data-length="{{ $price->hair_length }}"
                    data-pricing-type="{{ $service->pricing_type }}">

                    @if ($service->pricing_type === 'custom')
                        {{ $price->price_tier === 'owner' ? 'Owner' : 'Stylist' }}
                        - Rp{{ number_format($price->price, 0, ',', '.') }}
                    @else
                        {{ $price->price_tier === 'owner' ? 'Owner' : 'Stylist' }}
                        - {{ ucfirst($price->hair_length) }}
                        - Rp{{ number_format($price->price, 0, ',', '.') }}
                    @endif

                </option>
            @endforeach
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('serviceContainer');
            const addButton = document.getElementById('addService');
            const customerSelect = document.getElementById('customer_id');
            const customerName = document.getElementById('customer_name');
            const customerPhone = document.getElementById('customer_phone');
            const bookingType = document.getElementById('booking_type');

            function updateServiceNumbers() {
                const items = container.querySelectorAll('.service-item');

                items.forEach((item, index) => {
                    item.querySelector('.service-number').textContent =
                        'Layanan ' + (index + 1);

                    const removeButton = item.querySelector('.remove-service');
                    removeButton.classList.toggle('hidden', items.length === 1);
                });
            }

            function updatePriceOptions(item) {
                const serviceSelect = item.querySelector('.service-select');
                const priceSelect = item.querySelector('.price-select');
                const serviceId = serviceSelect.value;

                priceSelect.value = '';
                priceSelect.innerHTML =
                    '<option value="">-- Pilih Harga --</option>';

                if (!serviceId) {
                    priceSelect.disabled = true;
                    return;
                }

                const allOptions = document.querySelectorAll(
                    '#priceOptionsTemplate option'
                );

                allOptions.forEach(option => {
                    if (option.dataset.service === serviceId) {
                        priceSelect.appendChild(option.cloneNode(true));
                    }
                });

                priceSelect.disabled = priceSelect.options.length <= 1;

                // Jika hanya ada satu pilihan harga, pilih otomatis.
                if (priceSelect.options.length === 2) {
                    priceSelect.selectedIndex = 1;
                }
            }

            function bindServiceEvents(item) {
                item.querySelector('.service-select').addEventListener(
                    'change',
                    function () {
                        updatePriceOptions(item);
                    }
                );

                item.querySelector('.remove-service').addEventListener(
                    'click',
                    function () {
                        item.remove();
                        reindexServices();
                        updateServiceNumbers();
                    }
                );
            }

            function reindexServices() {
                const items = container.querySelectorAll('.service-item');

                items.forEach((item, index) => {
                    item.dataset.index = index;

                    item.querySelectorAll('[name]').forEach(input => {
                        input.name = input.name.replace(
                            /items\[\d+\]/,
                            'items[' + index + ']'
                        );
                    });
                });
            }

            addButton.addEventListener('click', function () {
                const firstItem = container.querySelector('.service-item');
                const newItem = firstItem.cloneNode(true);

                newItem.querySelectorAll('input, textarea, select').forEach(input => {
                    if (input.tagName === 'SELECT') {
                        input.selectedIndex = 0;

                        if (input.multiple) {
                            Array.from(input.options).forEach(option => {
                                option.selected = false;
                            });
                        }
                    } else {
                        input.value = input.type === 'number' ? 1 : '';
                    }
                });

                const newPriceSelect = newItem.querySelector('.price-select');

                newPriceSelect.disabled = true;
                newPriceSelect.innerHTML =
                    '<option value="">Pilih layanan terlebih dahulu</option>';

                container.appendChild(newItem);

                reindexServices();
                bindServiceEvents(newItem);
                updateServiceNumbers();
            });

            // Event layanan pertama.
            container.querySelectorAll('.service-item').forEach(item => {
                bindServiceEvents(item);
            });

            // Isi otomatis data pelanggan terdaftar.
            customerSelect.addEventListener('change', function () {
                const selected = this.options[this.selectedIndex];

                if (this.value) {
                    customerName.value = selected.dataset.name || '';
                    customerPhone.value = selected.dataset.phone || '';
                } else {
                    customerName.value = '';
                    customerPhone.value = '';
                }
            });

            // Pengaturan Walk-In.
            bookingType.addEventListener('change', function () {
                if (this.value === 'walk_in') {
                    const dateInput = document.querySelector(
                        '[name="booking_date"]'
                    );

                    dateInput.value = '{{ now()->toDateString() }}';
                }
            });

            updateServiceNumbers();
        });
    </script>
</x-app-layout>
