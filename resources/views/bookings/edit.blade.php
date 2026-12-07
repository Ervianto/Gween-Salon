
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Edit Booking
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Perbarui informasi booking dan layanan pelanggan
                </p>
            </div>

            <a href="{{ route('bookings.show', $booking) }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#E8DCCB] text-[#49372F] text-sm font-semibold hover:bg-[#D6C3AD]">
                Kembali ke Detail
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto">

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <p class="font-semibold mb-2">Ada data yang perlu diperiksa:</p>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('bookings.update', $booking) }}" id="bookingForm">
                @csrf
                @method('PUT')

                {{-- INFORMASI BOOKING --}}
                <div class="bg-white rounded-2xl shadow-sm border border-[#EDE5DC] p-6 mb-6">
                    <div class="mb-5">
                        <h3 class="text-lg font-bold text-[#49372F]">Informasi Booking</h3>
                        <p class="text-sm text-[#8A786B] mt-1">
                            Nomor booking: {{ $booking->booking_code }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Jenis Kunjungan
                            </label>
                            <select name="booking_type" id="booking_type"
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                                <option value="booking"
                                    {{ old('booking_type', $booking->booking_type) == 'booking' ? 'selected' : '' }}>
                                    Booking
                                </option>
                                <option value="walk_in"
                                    {{ old('booking_type', $booking->booking_type) == 'walk_in' ? 'selected' : '' }}>
                                    Walk-In
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Tanggal Kunjungan
                            </label>
                            <input type="date" name="booking_date" id="booking_date"
                                value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}"
                                min="{{ now()->toDateString() }}"
                                required
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Jam Mulai
                            </label>
                            <input type="time" name="start_time"
                                value="{{ old('start_time', substr($booking->start_time ?? '', 0, 5)) }}"
                                required
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Pelanggan Terdaftar
                            </label>
                            <select name="customer_id" id="customer_id"
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                                <option value="">-- Tanpa pelanggan terdaftar --</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        data-name="{{ $customer->name }}"
                                        data-phone="{{ $customer->phone }}"
                                        {{ (string) old('customer_id', $booking->customer_id) === (string) $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                        @if ($customer->phone)
                                            - {{ $customer->phone }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-[#8A786B] mt-1">
                                Tidak wajib memilih pelanggan terdaftar.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Nama Pelanggan
                            </label>
                            <input type="text" name="customer_name" id="customer_name"
                                value="{{ old('customer_name', $booking->customer_name) }}"
                                placeholder="Nama pelanggan (opsional)"
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Nomor WhatsApp
                            </label>
                            <input type="text" name="customer_phone" id="customer_phone"
                                value="{{ old('customer_phone', $booking->customer_phone) }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Catatan Booking
                            </label>
                            <textarea name="notes" rows="3"
                                placeholder="Catatan tambahan..."
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">{{ old('notes', $booking->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- DAFTAR LAYANAN --}}
                <div class="bg-white rounded-2xl shadow-sm border border-[#EDE5DC] p-6 mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                        <div>
                            <h3 class="text-lg font-bold text-[#49372F]">Layanan yang Dipilih</h3>
                            <p class="text-sm text-[#8A786B] mt-1">
                                Satu kunjungan dapat memiliki beberapa layanan dan stylist.
                            </p>
                        </div>

                        <button type="button" id="addItem"
                            class="px-4 py-2 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#3B2A23]">
                            + Tambah Layanan
                        </button>
                    </div>

                    <div id="itemsContainer" class="space-y-5">
                        @foreach ($booking->items as $index => $item)
                            @php
                                $selectedEmployees = $item->employees->pluck('employee_id')->toArray();
                            @endphp

                            <div class="booking-item rounded-xl border border-[#E8DCCB] bg-[#FAF7F2] p-5">
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="font-bold text-[#49372F] item-title">
                                        Layanan {{ $index + 1 }}
                                    </h4>

                                    <button type="button"
                                        class="remove-item text-sm font-semibold text-red-500 hover:text-red-700">
                                        Hapus
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                            Pilih Layanan
                                        </label>
                                        <select name="items[{{ $index }}][service_id]"
                                            class="service-select w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                                            required>
                                            <option value="">-- Pilih layanan --</option>
                                            @foreach ($services as $service)
                                                <option value="{{ $service->id }}"
                                                    data-pricing-type="{{ $service->pricing_type }}"
                                                    {{ (string) $item->service_id === (string) $service->id ? 'selected' : '' }}>
                                                    {{ $service->name }}
                                                    @if ($service->category)
                                                        ({{ $service->category->name }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                            Pilihan Harga
                                        </label>
                                        <select name="items[{{ $index }}][service_price_id]"
                                            class="price-select w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                                            required>
                                            <option value="">-- Pilih harga --</option>
                                            @foreach ($services as $service)
                                                @foreach ($service->prices as $price)
                                                    <option value="{{ $price->id }}"
                                                        data-service-id="{{ $service->id }}"
                                                        data-price="{{ $price->price }}"
                                                        {{ (string) $item->service_price_id === (string) $price->id ? 'selected' : '' }}>
                                                        {{ $service->name }} -
                                                        {{ $price->price_tier === 'owner' ? 'Owner' : 'Stylist' }}
                                                        @if ($price->hair_length !== 'none')
                                                            / {{ ucfirst($price->hair_length) }}
                                                        @endif
                                                        - Rp {{ number_format($price->price, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                            Jumlah
                                        </label>
                                        <input type="number"
                                            name="items[{{ $index }}][quantity]"
                                            min="1"
                                            value="{{ old("items.$index.quantity", $item->quantity) }}"
                                            required
                                            class="quantity-input w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                            Estimasi Harga
                                        </label>
                                        <input type="text"
                                            class="price-display w-full rounded-xl border-[#DED3C8] bg-gray-100"
                                            value="Rp {{ number_format($item->subtotal, 0, ',', '.') }}"
                                            readonly>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                            Stylist yang Menangani
                                        </label>
                                        <select name="items[{{ $index }}][employee_ids][]"
                                            class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                                            multiple size="4" required>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}"
                                                    {{ in_array($employee->id, $selectedEmployees) ? 'selected' : '' }}>
                                                    {{ $employee->user->name ?? $employee->name ?? 'Stylist' }}
                                                    @if ($employee->employee_code)
                                                        ({{ $employee->employee_code }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <p class="text-xs text-[#8A786B] mt-1">
                                            Bisa memilih lebih dari satu stylist. Gunakan Ctrl saat memilih beberapa nama.
                                        </p>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                            Catatan Layanan
                                        </label>
                                        <input type="text"
                                            name="items[{{ $index }}][notes]"
                                            value="{{ old("items.$index.notes", $item->notes) }}"
                                            placeholder="Catatan khusus untuk layanan ini"
                                            class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 rounded-xl bg-[#F4EDE5] p-4 flex items-center justify-between">
                        <span class="font-semibold text-[#49372F]">Estimasi Total Layanan</span>
                        <span id="grandTotal" class="text-xl font-bold text-[#49372F]">
                            Rp {{ number_format($booking->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                    <a href="{{ route('bookings.show', $booking) }}"
                        class="px-6 py-3 rounded-xl border border-[#D6C3AD] text-[#49372F] text-center font-semibold hover:bg-[#F4EDE5]">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-6 py-3 rounded-xl bg-[#49372F] text-white font-semibold hover:bg-[#3B2A23]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            {{-- TEMPLATE LAYANAN BARU --}}
            <template id="itemTemplate">
                <div class="booking-item rounded-xl border border-[#E8DCCB] bg-[#FAF7F2] p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-[#49372F] item-title">Layanan</h4>
                        <button type="button"
                            class="remove-item text-sm font-semibold text-red-500 hover:text-red-700">
                            Hapus
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Pilih Layanan
                            </label>
                            <select name="items[__INDEX__][service_id]"
                                class="service-select w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                                required>
                                <option value="">-- Pilih layanan --</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}"
                                        data-pricing-type="{{ $service->pricing_type }}">
                                        {{ $service->name }}
                                        @if ($service->category)
                                            ({{ $service->category->name }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Pilihan Harga
                            </label>
                            <select name="items[__INDEX__][service_price_id]"
                                class="price-select w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                                required>
                                <option value="">-- Pilih layanan terlebih dahulu --</option>
                                @foreach ($services as $service)
                                    @foreach ($service->prices as $price)
                                        <option value="{{ $price->id }}"
                                            data-service-id="{{ $service->id }}"
                                            data-price="{{ $price->price }}">
                                            {{ $service->name }} -
                                            {{ $price->price_tier === 'owner' ? 'Owner' : 'Stylist' }}
                                            @if ($price->hair_length !== 'none')
                                                / {{ ucfirst($price->hair_length) }}
                                            @endif
                                            - Rp {{ number_format($price->price, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Jumlah
                            </label>
                            <input type="number" name="items[__INDEX__][quantity]"
                                min="1" value="1" required
                                class="quantity-input w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Estimasi Harga
                            </label>
                            <input type="text"
                                class="price-display w-full rounded-xl border-[#DED3C8] bg-gray-100"
                                value="Rp 0" readonly>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Stylist yang Menangani
                            </label>
                            <select name="items[__INDEX__][employee_ids][]"
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                                multiple size="4" required>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->user->name ?? $employee->name ?? 'Stylist' }}
                                        @if ($employee->employee_code)
                                            ({{ $employee->employee_code }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-[#8A786B] mt-1">
                                Bisa memilih lebih dari satu stylist. Gunakan Ctrl saat memilih beberapa nama.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Catatan Layanan
                            </label>
                            <input type="text" name="items[__INDEX__][notes]"
                                placeholder="Catatan khusus untuk layanan ini"
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]">
                        </div>
                    </div>
                </div>
            </template>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('itemsContainer');
            const template = document.getElementById('itemTemplate');
            const addButton = document.getElementById('addItem');
            const customerSelect = document.getElementById('customer_id');
            const customerName = document.getElementById('customer_name');
            const customerPhone = document.getElementById('customer_phone');
            const bookingType = document.getElementById('booking_type');
            const bookingDate = document.getElementById('booking_date');

            let itemIndex = {{ $booking->items->count() }};

            function formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
            }

            function updateGrandTotal() {
                let total = 0;

                container.querySelectorAll('.booking-item').forEach(item => {
                    const priceSelect = item.querySelector('.price-select');
                    const quantityInput = item.querySelector('.quantity-input');
                    const selectedOption = priceSelect.options[priceSelect.selectedIndex];

                    const price = selectedOption && selectedOption.dataset.price
                        ? Number(selectedOption.dataset.price)
                        : 0;

                    const quantity = Number(quantityInput.value || 1);
                    const subtotal = price * quantity;

                    item.querySelector('.price-display').value = formatRupiah(subtotal);
                    total += subtotal;
                });

                document.getElementById('grandTotal').textContent = formatRupiah(total);
            }

            function filterPrices(item, preserveSelection = true) {
                const serviceSelect = item.querySelector('.service-select');
                const priceSelect = item.querySelector('.price-select');
                const serviceId = serviceSelect.value;
                const previousValue = preserveSelection ? priceSelect.value : '';

                Array.from(priceSelect.options).forEach((option, index) => {
                    if (index === 0) {
                        option.hidden = false;
                        return;
                    }

                    option.hidden = option.dataset.serviceId !== serviceId;
                });

                const selectedOption = Array.from(priceSelect.options).find(option =>
                    option.value === previousValue &&
                    !option.hidden
                );

                if (selectedOption) {
                    priceSelect.value = previousValue;
                } else {
                    priceSelect.value = '';
                }

                updateGrandTotal();
            }

            function refreshTitles() {
                container.querySelectorAll('.booking-item').forEach((item, index) => {
                    item.querySelector('.item-title').textContent = 'Layanan ' + (index + 1);
                });
            }

            function addItem() {
                const html = template.innerHTML.replaceAll('__INDEX__', itemIndex);
                container.insertAdjacentHTML('beforeend', html);

                itemIndex++;

                refreshTitles();
                updateGrandTotal();
            }

            addButton.addEventListener('click', addItem);

            container.addEventListener('click', function (event) {
                if (event.target.classList.contains('remove-item')) {
                    const items = container.querySelectorAll('.booking-item');

                    if (items.length <= 1) {
                        alert('Minimal harus ada satu layanan dalam booking.');
                        return;
                    }

                    event.target.closest('.booking-item').remove();

                    refreshTitles();
                    updateGrandTotal();
                }
            });

            container.addEventListener('change', function (event) {
                const item = event.target.closest('.booking-item');

                if (!item) return;

                if (event.target.classList.contains('service-select')) {
                    filterPrices(item, false);
                }

                if (event.target.classList.contains('price-select')) {
                    updateGrandTotal();
                }
            });

            container.addEventListener('input', function (event) {
                if (event.target.classList.contains('quantity-input')) {
                    updateGrandTotal();
                }
            });

            customerSelect.addEventListener('change', function () {
                const option = this.options[this.selectedIndex];

                if (this.value) {
                    customerName.value = option.dataset.name || '';
                    customerPhone.value = option.dataset.phone || '';
                }
            });

            bookingType.addEventListener('change', function () {
                if (this.value === 'walk_in') {
                    bookingDate.value = new Date().toLocaleDateString('en-CA');
                }
            });

            // Filter harga sesuai layanan saat halaman pertama dibuka.
            // Pilihan harga lama tetap dipertahankan jika masih sesuai.
            container.querySelectorAll('.booking-item').forEach(item => {
                filterPrices(item, true);
            });

            refreshTitles();
            updateGrandTotal();
        });
    </script>
</x-app-layout>
