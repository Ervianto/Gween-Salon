
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Point of Sale
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Katalog produk, layanan, dan keranjang transaksi Gween Salon
            </p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-6 rounded-2xl bg-[#49372F] p-6 text-white">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-semibold tracking-widest text-[#E8DCCB]">
                            GWEEN SALON MANAGEMENT
                        </p>
                        <h1 class="mt-1 text-2xl font-bold">
                            Kasir & Transaksi
                        </h1>
                        <p class="mt-1 text-sm text-[#E8DCCB]">
                            Pilih produk atau layanan untuk memulai transaksi.
                        </p>
                    </div>

                    <div class="rounded-xl bg-white/10 px-4 py-3">
                        <p class="text-xs text-[#E8DCCB]">KATALOG TERSEDIA</p>
                        <p class="mt-1 text-lg font-bold">
                            {{ $products->count() }} Produk
                            <span class="mx-1 text-[#CDB9A5]">|</span>
                            {{ $services->count() }} Layanan
                        </p>
                    </div>
                </div>
            </div>

            {{-- AREA KATALOG DAN KERANJANG --}}
            <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

                {{-- KATALOG --}}
                <div class="space-y-5 xl:col-span-2">

                    {{-- PENCARIAN --}}
                    <div class="rounded-2xl border border-[#E8DCCB] bg-white p-4 shadow-sm">
                        <label for="catalogSearch"
                            class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                            Cari produk atau layanan
                        </label>

                        <div class="relative">
                            <input
                                type="text"
                                id="catalogSearch"
                                placeholder="Ketik nama produk atau layanan..."
                                class="w-full rounded-xl border-[#E8DCCB] py-3 pl-4 pr-4 text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <button type="button" data-filter="all"
                                class="catalog-filter rounded-lg bg-[#49372F] px-4 py-2 text-sm font-semibold text-white">
                                Semua
                            </button>

                            <button type="button" data-filter="product"
                                class="catalog-filter rounded-lg border border-[#E8DCCB] px-4 py-2 text-sm font-semibold text-[#6E5A4F] hover:bg-[#FAF7F2]">
                                Produk
                            </button>

                            <button type="button" data-filter="service"
                                class="catalog-filter rounded-lg border border-[#E8DCCB] px-4 py-2 text-sm font-semibold text-[#6E5A4F] hover:bg-[#FAF7F2]">
                                Layanan
                            </button>
                        </div>
                    </div>

                    {{-- KATALOG PRODUK --}}
                    <section id="productSection">
                        <div class="mb-3 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-[#3B2A23]">
                                    Produk Salon
                                </h3>
                                <p class="text-xs text-[#8B7769]">
                                    Pilih produk yang ingin dibeli pelanggan.
                                </p>
                            </div>

                            <span class="rounded-full bg-[#F5EBDD] px-3 py-1 text-xs font-semibold text-[#6E5A4F]">
                                {{ $products->count() }} produk
                            </span>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @forelse($products as $product)
                                <div
                                    class="catalog-card rounded-2xl border border-[#E8DCCB] bg-white p-4 shadow-sm"
                                    data-type="product"
                                    data-search="{{ strtolower($product->name . ' ' . $product->sku . ' ' . ($product->category->name ?? '')) }}"
                                >
                                    <div class="flex h-28 items-center justify-center rounded-xl bg-[#FAF7F2]">
                                        @if($product->image)
                                            <img
                                                src="{{ asset('storage/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                                class="h-full w-full rounded-xl object-contain"
                                            >
                                        @else
                                            <span class="text-4xl">🛍️</span>
                                        @endif
                                    </div>

                                    <div class="mt-3">
                                        <p class="text-xs text-[#A88769]">
                                            {{ $product->category->name ?? 'Produk Salon' }}
                                        </p>

                                        <h4 class="mt-1 font-bold text-[#3B2A23]">
                                            {{ $product->name }}
                                        </h4>

                                        <p class="mt-1 text-xs text-[#8B7769]">
                                            SKU: {{ $product->sku ?: '-' }}
                                        </p>

                                        <div class="mt-3 flex items-center justify-between gap-2">
                                            <div>
                                                <p class="text-xs text-[#8B7769]">Harga jual</p>
                                                <p class="font-bold text-[#49372F]">
                                                    Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
                                                </p>
                                            </div>

                                            <span class="text-right text-xs text-[#6E5A4F]">
                                                Stok<br>
                                                <strong>
                                                    {{ rtrim(rtrim(number_format((float) $product->stock_quantity, 3, '.', ''), '0'), '.') }}
                                                    {{ $product->unit }}
                                                </strong>
                                            </span>
                                        </div>

                                        <button
                                            type="button"
                                            class="add-to-cart mt-4 w-full rounded-xl bg-[#49372F] px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-[#3B2A23]"
                                            data-type="product"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-price="{{ $product->selling_price }}"
                                            data-stock="{{ $product->stock_quantity }}"
                                            data-unit="{{ $product->unit }}"
                                        >
                                            + Tambahkan
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full rounded-xl border border-dashed border-[#D8C7B6] p-8 text-center text-sm text-[#8B7769]">
                                    Belum ada produk yang bisa dijual atau stok produk sedang kosong.
                                </div>
                            @endforelse
                        </div>
                    </section>

                    {{-- KATALOG LAYANAN --}}
                    <section id="serviceSection">
                        <div class="mb-3 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-[#3B2A23]">
                                    Layanan Salon
                                </h3>
                                <p class="text-xs text-[#8B7769]">
                                    Pilih variasi harga sesuai kategori pelanggan dan panjang rambut.
                                </p>
                            </div>

                            <span class="rounded-full bg-[#F5EBDD] px-3 py-1 text-xs font-semibold text-[#6E5A4F]">
                                {{ $services->count() }} layanan
                            </span>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @forelse($services as $service)
                                <div
                                    class="catalog-card rounded-2xl border border-[#E8DCCB] bg-white p-5 shadow-sm"
                                    data-type="service"
                                    data-search="{{ strtolower($service->name . ' ' . ($service->category->name ?? '')) }}"
                                >
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-xs text-[#A88769]">
                                                {{ $service->category->name ?? 'Layanan Salon' }}
                                            </p>

                                            <h4 class="mt-1 font-bold text-[#3B2A23]">
                                                {{ $service->name }}
                                            </h4>

                                            <p class="mt-1 text-xs text-[#8B7769]">
                                                Durasi: {{ $service->duration_minutes }} menit
                                            </p>
                                        </div>

                                        <span class="rounded-lg bg-[#F5EBDD] px-2 py-1 text-xs text-[#6E5A4F]">
                                            ✂️ Layanan
                                        </span>
                                    </div>

                                    @if($service->description)
                                        <p class="mt-3 text-sm text-[#6E5A4F]">
                                            {{ $service->description }}
                                        </p>
                                    @endif

                                    <div class="mt-4 border-t border-[#F0E8DE] pt-3">
                                        <p class="mb-2 text-xs font-semibold text-[#6E5A4F]">
                                            Pilih variasi harga:
                                        </p>

                                        <div class="space-y-2">
                                            @forelse($service->prices as $price)
                                                <button
                                                    type="button"
                                                    class="add-to-cart flex w-full items-center justify-between gap-3 rounded-xl border border-[#E8DCCB] px-3 py-3 text-left transition hover:border-[#A88769] hover:bg-[#FAF7F2]"
                                                    data-type="service"
                                                    data-id="{{ $service->id }}"
                                                    data-price-id="{{ $price->id }}"
                                                    data-name="{{ $service->name }}"
                                                    data-price="{{ $price->price }}"
                                                    data-tier="{{ $price->price_tier }}"
                                                    data-length="{{ $price->hair_length }}"
                                                    data-duration="{{ $service->duration_minutes }}"
                                                >
                                                    <span>
                                                        <span class="block text-sm font-semibold text-[#49372F]">
                                                            {{ ucfirst($price->price_tier) }}
                                                        </span>

                                                        @if($service->pricing_type === 'hair_length')
                                                            <span class="mt-0.5 block text-xs text-[#8B7769]">
                                                                Panjang: {{ ucfirst($price->hair_length) }}
                                                            </span>
                                                        @else
                                                            <span class="mt-0.5 block text-xs text-[#8B7769]">
                                                                Harga Custom
                                                            </span>
                                                        @endif
                                                    </span>

                                                    <span class="text-right">
                                                        <span class="block text-sm font-bold text-[#49372F]">
                                                            Rp {{ number_format((float) $price->price, 0, ',', '.') }}
                                                        </span>
                                                        <span class="text-xs text-[#A88769]">
                                                            + Tambahkan
                                                        </span>
                                                    </span>
                                                </button>
                                            @empty
                                                <p class="rounded-lg bg-[#FAF7F2] p-3 text-xs text-[#8B7769]">
                                                    Harga layanan belum diatur.
                                                </p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full rounded-xl border border-dashed border-[#D8C7B6] p-8 text-center text-sm text-[#8B7769]">
                                    Belum ada layanan aktif.
                                </div>
                            @endforelse
                        </div>
                    </section>

                    <p id="emptySearch" class="hidden rounded-xl border border-dashed border-[#D8C7B6] p-6 text-center text-sm text-[#8B7769]">
                        Produk atau layanan tidak ditemukan.
                    </p>

                </div>

                {{-- KERANJANG --}}
                <aside class="xl:sticky xl:top-6">
                    <div class="overflow-hidden rounded-2xl border border-[#E8DCCB] bg-white shadow-sm">

                        <div class="bg-[#49372F] p-5 text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-bold">Keranjang</h3>
                                    <p class="mt-1 text-xs text-[#E8DCCB]">
                                        Daftar item transaksi
                                    </p>
                                </div>

                                <span id="cartCount"
                                    class="rounded-full bg-white/15 px-3 py-1 text-sm font-bold">
                                    0 item
                                </span>
                            </div>
                        </div>

                        {{-- PILIH BOOKING --}}
                        <div class="border-b border-[#E8DCCB] bg-[#FAF7F2] p-4">
                            <h4 class="mb-3 text-sm font-bold text-[#3B2A23]">
                                Hubungkan Booking
                            </h4>

                            <label for="bookingSelect"
                                class="mb-1 block text-xs font-semibold text-[#6E5A4F]">
                                Pilih booking pelanggan
                            </label>

                            <select
                                id="bookingSelect"
                                class="w-full rounded-xl border-[#E8DCCB] bg-white text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                                <option value="">Transaksi langsung / tanpa booking</option>

                                @foreach($bookings as $booking)
                                    <option value="{{ $booking->id }}">
                                        {{ $booking->booking_code }}
                                        — {{ $booking->customer->name ?? $booking->customer_name ?? 'Pelanggan umum' }}
                                        — {{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}
                                        {{ $booking->start_time ? \Carbon\Carbon::parse($booking->start_time)->format('H:i') : '' }}
                                    </option>
                                @endforeach
                            </select>

                            <p class="mt-2 text-xs text-[#8B7769]">
                                Pilih booking untuk mengambil layanan, pelanggan, stylist, dan DP yang sudah dibayarkan.
                            </p>

                            <div id="bookingLoading" class="mt-3 hidden text-xs font-semibold text-[#A88769]">
                                Mengambil data booking...
                            </div>

                            <div id="bookingError" class="mt-3 hidden rounded-lg bg-red-50 p-3 text-xs text-red-700"></div>

                            <div id="bookingInfo" class="mt-3 hidden rounded-xl border border-[#D8C7B6] bg-white p-3">
                                <p class="text-xs font-semibold text-[#8B7769]">BOOKING TERHUBUNG</p>
                                <p id="bookingCode" class="mt-1 font-bold text-[#49372F]">-</p>
                                <p id="bookingCustomer" class="mt-1 text-xs text-[#6E5A4F]">-</p>
                            </div>
                        </div>

                        {{-- IDENTITAS PELANGGAN --}}
                        <div class="border-b border-[#E8DCCB] p-4">
                            <h4 class="mb-3 text-sm font-bold text-[#3B2A23]">
                                Informasi Pelanggan
                            </h4>

                            <label for="customerSelect"
                                class="mb-1 block text-xs font-semibold text-[#6E5A4F]">
                                Pilih pelanggan (opsional)
                            </label>

                            <select
                                id="customerSelect"
                                class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                                <option value="">Pelanggan umum / tanpa registrasi</option>

                                @foreach($customers as $customer)
                                    <option
                                        value="{{ $customer->id }}"
                                        data-name="{{ $customer->name }}"
                                        data-phone="{{ $customer->phone }}"
                                    >
                                        {{ $customer->name }}
                                        {{ $customer->phone ? ' - ' . $customer->phone : '' }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="mt-3">
                                <label for="walkInName"
                                    class="mb-1 block text-xs font-semibold text-[#6E5A4F]">
                                    Nama pelanggan umum (opsional)
                                </label>

                                <input
                                    type="text"
                                    id="walkInName"
                                    maxlength="150"
                                    placeholder="Nama pelanggan"
                                    class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                                >
                            </div>

                            <div class="mt-3">
                                <label for="walkInPhone"
                                    class="mb-1 block text-xs font-semibold text-[#6E5A4F]">
                                    Nomor telepon (opsional)
                                </label>

                                <input
                                    type="text"
                                    id="walkInPhone"
                                    maxlength="20"
                                    placeholder="Nomor telepon"
                                    class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                                >
                            </div>
                        </div>

                        <div id="cartItems" class="max-h-[480px] min-h-[180px] space-y-3 overflow-y-auto p-4">
                            <div id="emptyCart" class="flex min-h-[160px] flex-col items-center justify-center text-center">
                                <span class="text-4xl">🛒</span>
                                <p class="mt-3 text-sm font-semibold text-[#49372F]">
                                    Keranjang masih kosong
                                </p>
                                <p class="mt-1 text-xs text-[#8B7769]">
                                    Pilih produk atau layanan terlebih dahulu.
                                </p>
                            </div>
                        </div>

                        <div class="border-t border-[#E8DCCB] bg-[#FAF7F2] p-5">
                            <div class="flex items-center justify-between text-sm text-[#6E5A4F]">
                                <span>Total item</span>
                                <span id="summaryQuantity" class="font-semibold">0</span>
                            </div>

                            <div class="mt-3 flex items-center justify-between">
                                <span class="font-bold text-[#3B2A23]">
                                    Subtotal
                                </span>
                                <span id="cartSubtotal"
                                    class="text-xl font-bold text-[#49372F]">
                                    Rp 0
                                </span>
                            </div>

                            <div id="bookingPaymentSummary" class="mt-4 hidden space-y-2 border-t border-[#E8DCCB] pt-4">
                                <div class="flex items-center justify-between text-sm text-[#6E5A4F]">
                                    <span>Diskon booking</span>
                                    <span id="bookingDiscountDisplay" class="font-semibold">Rp 0</span>
                                </div>

                                <div class="flex items-center justify-between text-sm text-[#6E5A4F]">
                                    <span>DP sudah dibayar</span>
                                    <span id="bookingDpDisplay" class="font-semibold text-green-700">Rp 0</span>
                                </div>

                                <div class="flex items-center justify-between border-t border-[#E8DCCB] pt-3">
                                    <span class="font-bold text-[#3B2A23]">Sisa tagihan</span>
                                    <span id="remainingAmountDisplay" class="text-lg font-bold text-[#49372F]">
                                        Rp 0
                                    </span>
                                </div>
                            </div>

                            <button
                                type="button"
                                id="clearCart"
                                class="mt-5 w-full rounded-xl border border-[#D8C7B6] px-4 py-2.5 text-sm font-semibold text-[#6E5A4F] transition hover:bg-white"
                            >
                                Kosongkan Keranjang
                            </button>

                            <button
                                type="button"
                                id="checkoutButton"
                                disabled
                                class="mt-3 w-full cursor-not-allowed rounded-xl bg-[#B9AA9D] px-4 py-3 text-sm font-bold text-white transition"
                            >
                                Lanjut ke Pembayaran
                            </button>

                            <p class="mt-2 text-center text-xs text-[#8B7769]">
                                Fitur checkout akan diaktifkan pada tahap berikutnya.
                            </p>
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </div>

    {{-- MODAL CHECKOUT --}}
    <div id="checkoutModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/50 p-4">

        <div class="my-8 w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl">

            <div class="bg-[#49372F] p-5 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold">Pembayaran Transaksi</h3>
                        <p class="mt-1 text-xs text-[#E8DCCB]">
                            Periksa tagihan sebelum menyelesaikan transaksi.
                        </p>
                    </div>

                    <button type="button" id="closeCheckout"
                        class="rounded-lg px-3 py-1 text-xl text-white hover:bg-white/10">
                        &times;
                    </button>
                </div>
            </div>

            <div class="space-y-4 p-5">

                {{-- RINCIAN TAGIHAN --}}
                <div class="rounded-xl bg-[#FAF7F2] p-4">
                    <div class="flex justify-between text-sm text-[#6E5A4F]">
                        <span>Subtotal</span>
                        <strong id="checkoutSubtotal">Rp 0</strong>
                    </div>

                    <div class="mt-2 flex justify-between text-sm text-[#6E5A4F]">
                        <span>Diskon Booking</span>
                        <strong id="checkoutBookingDiscount">Rp 0</strong>
                    </div>

                    <div class="mt-2 flex justify-between text-sm text-[#6E5A4F]">
                        <span>Diskon Tambahan</span>
                        <strong id="checkoutManualDiscount">Rp 0</strong>
                    </div>

                    <div class="mt-2 flex justify-between text-sm text-[#6E5A4F]">
                        <span>DP Booking</span>
                        <strong id="checkoutDp" class="text-green-700">Rp 0</strong>
                    </div>

                    <div class="mt-3 flex justify-between border-t border-[#D8C7B6] pt-3">
                        <span class="font-bold text-[#3B2A23]">Total Pembayaran</span>
                        <strong id="checkoutTotal" class="text-xl text-[#49372F]">
                            Rp 0
                        </strong>
                    </div>
                </div>

                {{-- DISKON TAMBAHAN --}}
                <div>
                    <label for="manualDiscountInput"
                        class="mb-1 block text-sm font-semibold text-[#3B2A23]">
                        Diskon tambahan (Rp)
                    </label>

                    <input
                        type="number"
                        id="manualDiscountInput"
                        min="0"
                        step="1"
                        value="0"
                        class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                    >

                    <p id="bookingDiscountNotice" class="mt-1 hidden text-xs text-[#8B7769]">
                        Diskon booking sudah otomatis diperhitungkan. Diskon tambahan tidak dapat dimasukkan pada tahap ini.
                    </p>
                </div>

                {{-- METODE PEMBAYARAN --}}
                <div>
                    <label for="paymentMethod"
                        class="mb-1 block text-sm font-semibold text-[#3B2A23]">
                        Metode pembayaran
                    </label>

                    <select
                        id="paymentMethod"
                        class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                    >
                        <option value="cash">Tunai</option>
                        <option value="transfer">Transfer</option>
                        <option value="qris">QRIS</option>
                        <option value="debit">Debit</option>
                        <option value="credit">Kredit</option>
                    </select>
                </div>

                {{-- PEMBAYARAN TUNAI --}}
                <div id="cashPaymentFields">
                    <label for="cashReceived"
                        class="mb-1 block text-sm font-semibold text-[#3B2A23]">
                        Uang diterima (Rp)
                    </label>

                    <input
                        type="number"
                        id="cashReceived"
                        min="0"
                        step="1"
                        placeholder="Masukkan uang dari pelanggan"
                        class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                    >

                    <div class="mt-2 flex justify-between rounded-lg bg-[#FAF7F2] p-3">
                        <span class="text-sm font-semibold text-[#6E5A4F]">Kembalian</span>
                        <strong id="cashChange" class="text-[#49372F]">Rp 0</strong>
                    </div>
                </div>

                {{-- NOMOR REFERENSI --}}
                <div id="referencePaymentFields" class="hidden">
                    <label for="paymentReference"
                        class="mb-1 block text-sm font-semibold text-[#3B2A23]">
                        Nomor referensi / bukti pembayaran
                    </label>

                    <input
                        type="text"
                        id="paymentReference"
                        maxlength="100"
                        placeholder="Nomor referensi (opsional)"
                        class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                    >
                </div>

                {{-- CATATAN --}}
                <div>
                    <label for="transactionNotes"
                        class="mb-1 block text-sm font-semibold text-[#3B2A23]">
                        Catatan transaksi (opsional)
                    </label>

                    <textarea
                        id="transactionNotes"
                        rows="2"
                        maxlength="1000"
                        placeholder="Catatan tambahan..."
                        class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                    ></textarea>
                </div>

                <div id="checkoutValidation"
                    class="hidden rounded-xl bg-red-50 p-3 text-sm text-red-700">
                </div>

                <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row">
                    <button
                        type="button"
                        id="cancelCheckout"
                        class="w-full rounded-xl border border-[#D8C7B6] px-4 py-3 text-sm font-semibold text-[#6E5A4F] hover:bg-[#FAF7F2]"
                    >
                        Batal
                    </button>

                    <button
                        type="button"
                        disabled
                        id="saveTransactionButton"
                        class="w-full cursor-not-allowed rounded-xl bg-[#B9AA9D] px-4 py-3 text-sm font-bold text-white"
                    >
                        Simpan Transaksi
                    </button>
                </div>

                <p class="text-center text-xs text-[#8B7769]">
                    Penyimpanan transaksi akan diaktifkan setelah validasi server dan pengurangan stok selesai dibuat.
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cart = [];

            let selectedBookingId = null;
            let bookingDp = 0;
            let bookingDiscount = 0;

            const employees = @json(
                $employees->map(function ($employee) {
                    return [
                        'id' => $employee->id,
                        'name' => $employee->user->name
                            ?? $employee->name
                            ?? 'Stylist',
                    ];
                })->values()
            );

            const cartItems = document.getElementById('cartItems');
            const cartCount = document.getElementById('cartCount');
            const cartSubtotal = document.getElementById('cartSubtotal');
            const summaryQuantity = document.getElementById('summaryQuantity');

            const searchInput = document.getElementById('catalogSearch');
            const filterButtons = document.querySelectorAll('.catalog-filter');
            const productSection = document.getElementById('productSection');
            const serviceSection = document.getElementById('serviceSection');
            const emptySearch = document.getElementById('emptySearch');

            const bookingSelect = document.getElementById('bookingSelect');
            const bookingLoading = document.getElementById('bookingLoading');
            const bookingError = document.getElementById('bookingError');
            const bookingInfo = document.getElementById('bookingInfo');
            const bookingPaymentSummary = document.getElementById('bookingPaymentSummary');

            const customerSelect = document.getElementById('customerSelect');
            const walkInName = document.getElementById('walkInName');
            const walkInPhone = document.getElementById('walkInPhone');

            const checkoutModal = document.getElementById('checkoutModal');
            const paymentMethod = document.getElementById('paymentMethod');
            const cashPaymentFields = document.getElementById('cashPaymentFields');
            const referencePaymentFields = document.getElementById('referencePaymentFields');
            const manualDiscountInput = document.getElementById('manualDiscountInput');
            const cashReceived = document.getElementById('cashReceived');

            const bookingDetailsUrl = @json(route('pos.booking-details', ['booking' => '__BOOKING_ID__']));
            const receiptUrlTemplate = @json(route('transactions.receipt', ['transaction' => '__TRANSACTION_ID__']));

            let activeFilter = 'all';

            function formatRupiah(value) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0
                }).format(Number(value) || 0);
            }

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function (char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[char];
                });
            }

            function getItemKey(item) {
                if (item.type === 'product') {
                    return `product-${item.id}`;
                }

                // Setiap baris layanan booking harus tetap terpisah.
                if (item.bookingItemId) {
                    return `booking-service-${item.bookingItemId}`;
                }

                return `service-${item.id}-${item.priceId}`;
            }

            function resetBookingAndCustomerState(clearSelectBooking = true) {
                selectedBookingId = null;
                bookingDp = 0;
                bookingDiscount = 0;

                if (clearSelectBooking && bookingSelect) {
                    bookingSelect.value = '';
                }
                if (bookingInfo) {
                    bookingInfo.classList.add('hidden');
                }
                if (bookingPaymentSummary) {
                    bookingPaymentSummary.classList.add('hidden');
                }
                if (bookingError) {
                    bookingError.classList.add('hidden');
                    bookingError.textContent = '';
                }

                if (customerSelect) {
                    customerSelect.disabled = false;
                    customerSelect.value = '';
                }
                if (walkInName) {
                    walkInName.value = '';
                    walkInName.readOnly = false;
                }
                if (walkInPhone) {
                    walkInPhone.value = '';
                    walkInPhone.readOnly = false;
                }
            }

            function updateBookingSummary(subtotal) {
                if (!bookingPaymentSummary) return;

                if (!selectedBookingId) {
                    bookingPaymentSummary.classList.add('hidden');
                    return;
                }

                const discount = Math.min(bookingDiscount, subtotal);
                const remaining = Math.max(0, subtotal - discount - bookingDp);

                const discountEl = document.getElementById('bookingDiscountDisplay');
                const dpEl = document.getElementById('bookingDpDisplay');
                const remainingEl = document.getElementById('remainingAmountDisplay');

                if (discountEl) discountEl.textContent = formatRupiah(discount);
                if (dpEl) dpEl.textContent = formatRupiah(bookingDp);
                if (remainingEl) remainingEl.textContent = formatRupiah(remaining);

                bookingPaymentSummary.classList.remove('hidden');
            }

            function getCartSubtotal() {
                return cart.reduce(
                    (sum, item) => sum + (item.price * item.quantity),
                    0
                );
            }

            function getCheckoutAmounts() {
                const subtotal = getCartSubtotal();

                const manualDiscount = selectedBookingId
                    ? 0
                    : Math.max(0, Number(manualDiscountInput?.value) || 0);

                const bookingDiscountApplied = Math.min(
                    subtotal,
                    bookingDiscount
                );

                const remainingAfterBookingDiscount = Math.max(
                    0,
                    subtotal - bookingDiscountApplied
                );

                const manualDiscountApplied = Math.min(
                    remainingAfterBookingDiscount,
                    manualDiscount
                );

                const totalDiscount = bookingDiscountApplied + manualDiscountApplied;

                const total = Math.max(
                    0,
                    subtotal - totalDiscount - bookingDp
                );

                return {
                    subtotal,
                    bookingDiscount: bookingDiscountApplied,
                    manualDiscount: manualDiscountApplied,
                    dp: bookingDp,
                    total
                };
            }

            function updateCheckoutCalculation() {
                const amounts = getCheckoutAmounts();

                const subtotalEl = document.getElementById('checkoutSubtotal');
                const bookingDiscEl = document.getElementById('checkoutBookingDiscount');
                const manualDiscEl = document.getElementById('checkoutManualDiscount');
                const dpEl = document.getElementById('checkoutDp');
                const totalEl = document.getElementById('checkoutTotal');
                const changeEl = document.getElementById('cashChange');

                if (subtotalEl) subtotalEl.textContent = formatRupiah(amounts.subtotal);
                if (bookingDiscEl) bookingDiscEl.textContent = formatRupiah(amounts.bookingDiscount);
                if (manualDiscEl) manualDiscEl.textContent = formatRupiah(amounts.manualDiscount);
                if (dpEl) dpEl.textContent = formatRupiah(amounts.dp);
                if (totalEl) totalEl.textContent = formatRupiah(amounts.total);

                const received = Math.max(0, Number(cashReceived?.value) || 0);
                const change = Math.max(0, received - amounts.total);

                if (changeEl) changeEl.textContent = formatRupiah(change);
                updateSaveButtonState();
            }

            function updateSaveButtonState() {
                const saveButton = document.getElementById('saveTransactionButton');
                if (!saveButton) return;

                const amounts = getCheckoutAmounts();

                const hasInvalidService = cart.some(item =>
                    item.type === 'service' && item.employees.length === 0
                );

                const currentMethod = paymentMethod?.value || 'cash';
                const isCash = currentMethod === 'cash';
                const received = Math.max(0, Number(cashReceived?.value) || 0);
                const paymentValid = !isCash || received >= amounts.total;

                const isValid =
                    cart.length > 0 &&
                    !hasInvalidService &&
                    paymentValid;

                saveButton.disabled = !isValid;

                saveButton.classList.toggle('cursor-not-allowed', !isValid);
                saveButton.classList.toggle('bg-[#B9AA9D]', !isValid);
                saveButton.classList.toggle('bg-[#49372F]', isValid);
                saveButton.classList.toggle('hover:bg-[#3B2A23]', isValid);
            }

            function addItem(button) {
                const type = button.dataset.type;
                const id = Number(button.dataset.id);
                const name = button.dataset.name;
                const price = Number(button.dataset.price);

                if (!id || !name || !Number.isFinite(price) || price < 0) {
                    alert('Data item tidak valid.');
                    return;
                }

                const item = {
                    type: type,
                    id: id,
                    priceId: button.dataset.priceId
                        ? Number(button.dataset.priceId)
                        : null,
                    bookingItemId: null,
                    name: name,
                    price: price,
                    quantity: 1,
                    employees: [],
                    stock: type === 'product'
                        ? Number(button.dataset.stock)
                        : null,
                    unit: button.dataset.unit || null,
                    tier: button.dataset.tier || null,
                    length: button.dataset.length || null,
                    pricingType: button.dataset.pricingType || null,
                    duration: button.dataset.duration
                        ? Number(button.dataset.duration)
                        : null
                };

                const key = getItemKey(item);
                const existing = cart.find(row => getItemKey(row) === key);

                if (existing) {
                    if (
                        existing.type === 'product' &&
                        Number.isFinite(existing.stock) &&
                        existing.quantity + 1 > existing.stock
                    ) {
                        alert('Jumlah melebihi stok produk yang tersedia.');
                        return;
                    }

                    existing.quantity++;
                } else {
                    if (
                        item.type === 'product' &&
                        Number.isFinite(item.stock) &&
                        item.stock < 1
                    ) {
                        alert('Stok produk tidak tersedia.');
                        return;
                    }

                    cart.push(item);
                }

                renderCart();
            }

            function renderCart() {
                const totalQuantity = cart.reduce(
                    (sum, item) => sum + item.quantity,
                    0
                );

                const subtotal = getCartSubtotal();

                if (cartCount) cartCount.textContent = `${totalQuantity} item`;
                if (summaryQuantity) summaryQuantity.textContent = totalQuantity;
                if (cartSubtotal) cartSubtotal.textContent = formatRupiah(subtotal);

                updateBookingSummary(subtotal);
                updateSaveButtonState();

                const checkoutButton = document.getElementById('checkoutButton');
                if (checkoutButton) {
                    const hasInvalidService = cart.some(item =>
                        item.type === 'service' && item.employees.length === 0
                    );

                    checkoutButton.disabled = cart.length === 0 || hasInvalidService;
                    checkoutButton.classList.toggle('cursor-not-allowed', checkoutButton.disabled);
                    checkoutButton.classList.toggle('bg-[#B9AA9D]', checkoutButton.disabled);
                    checkoutButton.classList.toggle('bg-[#49372F]', !checkoutButton.disabled);
                }

                if (cart.length === 0) {
                    cartItems.innerHTML = `
                        <div class="flex min-h-[160px] flex-col items-center justify-center text-center">
                            <span class="text-4xl">🛒</span>
                            <p class="mt-3 text-sm font-semibold text-[#49372F]">
                                Keranjang masih kosong
                            </p>
                            <p class="mt-1 text-xs text-[#8B7769]">
                                Pilih produk atau layanan terlebih dahulu.
                            </p>
                        </div>
                    `;
                    return;
                }

                cartItems.innerHTML = cart.map((item, index) => {
                    const variant = item.type === 'service'
                    ? (
                        item.length && item.length !== 'none'
                            ? `${escapeHtml(item.tier)} · ${escapeHtml(item.length)}`
                            : `${escapeHtml(item.tier)} · Custom`
                    )
                    : `Stok: ${item.stock ?? '-'} ${escapeHtml(item.unit || '')}`;

                    const stylistOptions = item.type === 'service'
                        ? `
                            <div class="mt-3 rounded-lg bg-[#FAF7F2] p-3">
                                <p class="mb-2 text-xs font-bold text-[#49372F]">
                                    Pilih Stylist (bisa lebih dari satu)
                                </p>

                                ${
                                    employees.length
                                        ? employees.map(employee => `
                                            <label class="flex items-center gap-2 py-1 text-xs text-[#6E5A4F]">
                                                <input
                                                    type="checkbox"
                                                    class="stylist-checkbox rounded border-[#D8C7B6] text-[#49372F] focus:ring-[#A88769]"
                                                    data-index="${index}"
                                                    data-employee-id="${employee.id}"
                                                    ${item.employees.includes(employee.id) ? 'checked' : ''}
                                                >
                                                ${escapeHtml(employee.name)}
                                            </label>
                                        `).join('')
                                        : '<p class="text-xs text-red-600">Belum ada stylist aktif.</p>'
                                }

                                <p class="mt-2 text-xs text-[#8B7769]">
                                    Dipilih: ${item.employees.length} stylist
                                </p>
                            </div>
                        `
                        : '';

                    return `
                        <div class="rounded-xl border border-[#E8DCCB] p-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#3B2A23]">
                                        ${escapeHtml(item.name)}
                                    </p>

                                    <p class="mt-1 text-xs text-[#8B7769]">
                                        ${item.type === 'product' ? 'Produk' : 'Layanan'}
                                        ${item.type === 'service' ? ' · ' + variant : ''}
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-[#49372F]">
                                        ${formatRupiah(item.price)}
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    data-action="remove"
                                    data-index="${index}"
                                    class="rounded-lg px-2 py-1 text-sm text-red-600 hover:bg-red-50"
                                >
                                    Hapus
                                </button>
                            </div>

                            ${stylistOptions}

                            <div class="mt-3 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        data-action="decrease"
                                        data-index="${index}"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#D8C7B6] font-bold text-[#49372F]"
                                    >−</button>

                                    <span class="min-w-6 text-center text-sm font-bold text-[#3B2A23]">
                                        ${item.quantity}
                                    </span>

                                    <button
                                        type="button"
                                        data-action="increase"
                                        data-index="${index}"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#D8C7B6] font-bold text-[#49372F]"
                                    >+</button>
                                </div>

                                <span class="text-sm font-bold text-[#49372F]">
                                    ${formatRupiah(item.price * item.quantity)}
                                </span>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            // Integrasi Booking ke POS.
            if (bookingSelect) {
                bookingSelect.addEventListener('change', async function () {
                    const bookingId = this.value;

                    if (bookingError) {
                        bookingError.classList.add('hidden');
                        bookingError.textContent = '';
                    }

                    if (!bookingId) {
                        if (cart.length > 0 && !confirm(
                            'Mengganti ke transaksi langsung akan mengosongkan keranjang. Lanjutkan?'
                        )) {
                            this.value = selectedBookingId || '';
                            return;
                        }

                        cart.length = 0;
                        resetBookingAndCustomerState(false);
                        renderCart();
                        return;
                    }

                    if (cart.length > 0 && !confirm(
                        'Memilih booking akan mengganti seluruh isi keranjang saat ini. Lanjutkan?'
                    )) {
                        this.value = selectedBookingId || '';
                        return;
                    }

                    if (bookingLoading) bookingLoading.classList.remove('hidden');
                    bookingSelect.disabled = true;

                    try {
                        const url = bookingDetailsUrl.replace(
                            '__BOOKING_ID__',
                            encodeURIComponent(bookingId)
                        );

                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const result = await response.json();

                        if (!response.ok) {
                            throw new Error(result.message || 'Gagal mengambil data booking.');
                        }

                        const booking = result.booking;

                        cart.length = 0;

                        selectedBookingId = Number(booking.id);
                        bookingDp = Number(booking.dp_paid || 0);
                        bookingDiscount = Number(booking.discount_amount || 0);

                        (booking.items || []).forEach(bookingItem => {
                            const itemType = bookingItem.type === 'product' ? 'product' : 'service';
                            const item = {
                                type: itemType,
                                id: Number(itemType === 'product'
                                    ? (bookingItem.product_id || bookingItem.id)
                                    : bookingItem.service_id),
                                bookingItemId: itemType === 'service' && bookingItem.booking_item_id
                                    ? Number(bookingItem.booking_item_id)
                                    : null,
                                priceId: bookingItem.service_price_id
                                    ? Number(bookingItem.service_price_id)
                                    : null,
                                name: bookingItem.name,
                                price: Number(bookingItem.unit_price),
                                quantity: Number(bookingItem.quantity || 1),
                                employees: Array.isArray(bookingItem.employees)
                                    ? bookingItem.employees.map(employee => Number(employee.id))
                                    : [],
                                stock: itemType === 'product' && bookingItem.stock !== undefined
                                    ? Number(bookingItem.stock)
                                    : null,
                                unit: bookingItem.unit || null,
                                tier: bookingItem.price_tier || null,
                                length: bookingItem.hair_length || null,
                                pricingType: bookingItem.hair_length === 'none'
                                    ? 'custom'
                                    : 'hair_length',
                                duration: bookingItem.duration_minutes
                                    ? Number(bookingItem.duration_minutes)
                                    : null
                            };

                            const existing = cart.find(row =>
                                getItemKey(row) === getItemKey(item)
                            );

                            if (existing) {
                                const nextQty = existing.quantity + item.quantity;
                                if (
                                    existing.type === 'product' &&
                                    Number.isFinite(existing.stock) &&
                                    nextQty > existing.stock
                                ) {
                                    existing.quantity = existing.stock;
                                } else {
                                    existing.quantity = nextQty;
                                }

                                item.employees.forEach(employeeId => {
                                    if (!existing.employees.includes(employeeId)) {
                                        existing.employees.push(employeeId);
                                    }
                                });
                            } else {
                                if (
                                    item.type === 'product' &&
                                    Number.isFinite(item.stock) &&
                                    item.quantity > item.stock
                                ) {
                                    item.quantity = Math.max(0, item.stock);
                                }
                                if (item.quantity > 0) {
                                    cart.push(item);
                                }
                            }
                        });

                        if (customerSelect) {
                            customerSelect.value = booking.customer_id ? String(booking.customer_id) : '';
                            customerSelect.disabled = true;
                        }

                        if (walkInName) {
                            walkInName.value = booking.customer_name || '';
                            walkInName.readOnly = true;
                        }
                        if (walkInPhone) {
                            walkInPhone.value = booking.customer_phone || '';
                            walkInPhone.readOnly = true;
                        }

                        const codeEl = document.getElementById('bookingCode');
                        const custEl = document.getElementById('bookingCustomer');
                        if (codeEl) codeEl.textContent = booking.booking_code || '';
                        if (custEl) custEl.textContent = booking.customer_name || 'Pelanggan umum';

                        if (bookingInfo) bookingInfo.classList.remove('hidden');

                        renderCart();
                    } catch (error) {
                        cart.length = 0;
                        resetBookingAndCustomerState(true);

                        if (bookingError) {
                            bookingError.textContent = error.message;
                            bookingError.classList.remove('hidden');
                        }

                        renderCart();
                    } finally {
                        if (bookingLoading) bookingLoading.classList.add('hidden');
                        bookingSelect.disabled = false;
                    }
                });
            }

            // Tambah item dari katalog.
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function () {
                    addItem(this);
                });
            });

            // Aksi jumlah dan hapus item di keranjang.
            cartItems.addEventListener('click', function (event) {
                const button = event.target.closest('button[data-action]');
                if (!button) return;

                const index = Number(button.dataset.index);
                const item = cart[index];
                if (!item) return;

                switch (button.dataset.action) {
                    case 'increase':
                        if (
                            item.type === 'product' &&
                            Number.isFinite(item.stock) &&
                            item.quantity + 1 > item.stock
                        ) {
                            alert('Jumlah melebihi stok yang tersedia.');
                            return;
                        }
                        item.quantity++;
                        break;

                    case 'decrease':
                        item.quantity--;
                        if (item.quantity <= 0) {
                            cart.splice(index, 1);
                        }
                        break;

                    case 'remove':
                        cart.splice(index, 1);
                        break;
                }

                renderCart();
            });

            // Memperbarui penugasan stylist pada setiap layanan.
            cartItems.addEventListener('change', function (event) {
                const checkbox = event.target.closest('.stylist-checkbox');
                if (!checkbox) return;

                const index = Number(checkbox.dataset.index);
                const employeeId = Number(checkbox.dataset.employeeId);
                const item = cart[index];
                if (!item || item.type !== 'service') return;

                if (checkbox.checked) {
                    if (!item.employees.includes(employeeId)) {
                        item.employees.push(employeeId);
                    }
                } else {
                    item.employees = item.employees.filter(id => id !== employeeId);
                }

                renderCart();
            });

            // Kosongkan keranjang.
            const clearCartBtn = document.getElementById('clearCart');
            if (clearCartBtn) {
                clearCartBtn.addEventListener('click', function () {
                    if (cart.length === 0 && !selectedBookingId) return;

                    if (confirm('Yakin ingin mengosongkan keranjang?')) {
                        cart.length = 0;
                        resetBookingAndCustomerState(true);
                        renderCart();
                    }
                });
            }

            // Pencarian katalog.
            function filterCatalog() {
                const keyword = (searchInput?.value || '').trim().toLowerCase();
                let visibleProducts = 0;
                let visibleServices = 0;

                document.querySelectorAll('.catalog-card').forEach(card => {
                    const type = card.dataset.type;
                    const searchText = card.dataset.search || '';

                    const matchesKeyword = searchText.includes(keyword);
                    const matchesType = activeFilter === 'all' || activeFilter === type;

                    const visible = matchesKeyword && matchesType;
                    card.classList.toggle('hidden', !visible);

                    if (visible && type === 'product') visibleProducts++;
                    if (visible && type === 'service') visibleServices++;
                });

                if (productSection) {
                    productSection.classList.toggle(
                        'hidden',
                        activeFilter === 'service' || visibleProducts === 0
                    );
                }

                if (serviceSection) {
                    serviceSection.classList.toggle(
                        'hidden',
                        activeFilter === 'product' || visibleServices === 0
                    );
                }

                if (emptySearch) {
                    emptySearch.classList.toggle(
                        'hidden',
                        (visibleProducts + visibleServices) > 0
                    );
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterCatalog);
            }

            filterButtons.forEach(button => {
                button.addEventListener('click', function () {
                    activeFilter = this.dataset.filter;

                    filterButtons.forEach(filter => {
                        filter.classList.remove('bg-[#49372F]', 'text-white');
                        filter.classList.add(
                            'border',
                            'border-[#E8DCCB]',
                            'text-[#6E5A4F]'
                        );
                    });

                    this.classList.add('bg-[#49372F]', 'text-white');
                    this.classList.remove(
                        'border',
                        'border-[#E8DCCB]',
                        'text-[#6E5A4F]'
                    );

                    filterCatalog();
                });
            });

            // Pilihan pelanggan dari database.
            if (customerSelect) {
                customerSelect.addEventListener('change', function () {
                    const selectedOption = this.options[this.selectedIndex];

                    if (this.value) {
                        if (walkInName) {
                            walkInName.value = selectedOption.dataset.name || '';
                            walkInName.readOnly = true;
                        }
                        if (walkInPhone) {
                            walkInPhone.value = selectedOption.dataset.phone || '';
                            walkInPhone.readOnly = true;
                        }
                    } else {
                        if (walkInName) {
                            walkInName.value = '';
                            walkInName.readOnly = false;
                        }
                        if (walkInPhone) {
                            walkInPhone.value = '';
                            walkInPhone.readOnly = false;
                        }
                    }
                });
            }

            // Kontrol modal checkout.
            function closeCheckoutModal() {
                if (!checkoutModal) return;
                checkoutModal.classList.add('hidden');
                checkoutModal.classList.remove('flex');
            }

            const checkoutBtn = document.getElementById('checkoutButton');
            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', function () {
                    if (cart.length === 0) return;
                    clearCheckoutError();

                    const hasInvalidService = cart.some(item =>
                        item.type === 'service' && item.employees.length === 0
                    );

                    if (hasInvalidService) {
                        alert('Pastikan setiap layanan sudah memiliki stylist.');
                        return;
                    }

                    if (manualDiscountInput) {
                        manualDiscountInput.value = '0';
                        manualDiscountInput.disabled = Boolean(selectedBookingId);
                    }
                    if (cashReceived) cashReceived.value = '';

                    const refInput = document.getElementById('paymentReference');
                    const notesInput = document.getElementById('transactionNotes');
                    const discountNotice = document.getElementById('bookingDiscountNotice');

                    if (refInput) refInput.value = '';
                    if (notesInput) notesInput.value = '';
                    if (discountNotice) discountNotice.classList.toggle('hidden', !selectedBookingId);

                    if (checkoutModal) {
                        checkoutModal.classList.remove('hidden');
                        checkoutModal.classList.add('flex');
                    }

                    updateCheckoutCalculation();
                });
            }

            const closeCheckoutBtn = document.getElementById('closeCheckout');
            if (closeCheckoutBtn) closeCheckoutBtn.addEventListener('click', closeCheckoutModal);

            const cancelCheckoutBtn = document.getElementById('cancelCheckout');
            if (cancelCheckoutBtn) cancelCheckoutBtn.addEventListener('click', closeCheckoutModal);

            if (paymentMethod) {
                paymentMethod.addEventListener('change', function () {
                    const isCash = this.value === 'cash';
                    if (cashPaymentFields) cashPaymentFields.classList.toggle('hidden', !isCash);
                    if (referencePaymentFields) referencePaymentFields.classList.toggle('hidden', isCash);
                    updateCheckoutCalculation();
                });
            }

            if (manualDiscountInput) {
                manualDiscountInput.addEventListener('input', updateCheckoutCalculation);
            }

            if (cashReceived) {
                cashReceived.addEventListener('input', updateCheckoutCalculation);
            }

            // ======================================================
            // PROSES SIMPAN TRANSAKSI KE BACKEND
            // ======================================================

            // ======================================================
            // MODAL TRANSAKSI BERHASIL DAN CETAK STRUK
            // ======================================================

            function showTransactionSuccess(result) {
                const transaction = result.transaction;

                const receiptUrl = receiptUrlTemplate.replace(
                    '__TRANSACTION_ID__',
                    encodeURIComponent(transaction.id)
                );

                const modal = document.createElement('div');

                modal.id = 'transactionSuccessModal';

                modal.className = `
                    fixed inset-0 z-[100] flex items-center justify-center
                    bg-black/50 p-4
                `;

                modal.innerHTML = `
                    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100">
                            <svg class="h-9 w-9 text-green-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2.5"
                                    d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                        </div>

                        <div class="mt-4 text-center">
                            <h2 class="text-xl font-bold text-[#3B2A23]">
                                Transaksi Berhasil!
                            </h2>

                            <p class="mt-1 text-sm text-[#8B7769]">
                                Pembayaran berhasil disimpan.
                            </p>
                        </div>

                        <div class="mt-5 rounded-xl bg-[#FAF7F2] p-4">
                            <div class="flex justify-between gap-3 text-sm">
                                <span class="text-[#8B7769]">Nomor Transaksi</span>
                                <span class="font-bold text-[#49372F] text-right">
                                    ${escapeHtml(transaction.transaction_number)}
                                </span>
                            </div>

                            <div class="mt-3 flex justify-between gap-3 text-sm">
                                <span class="text-[#8B7769]">Total Transaksi</span>
                                <span class="font-semibold text-[#49372F]">
                                    ${formatRupiah(transaction.total_amount)}
                                </span>
                            </div>

                            <div class="mt-2 flex justify-between gap-3 text-sm">
                                <span class="text-[#8B7769]">DP Booking</span>
                                <span class="font-semibold text-[#49372F]">
                                    ${formatRupiah(transaction.booking_dp_amount)}
                                </span>
                            </div>

                            <div class="mt-3 border-t border-[#E8DCCB] pt-3 flex justify-between gap-3">
                                <span class="text-sm font-bold text-[#49372F]">
                                    Dibayar
                                </span>
                                <span class="text-base font-bold text-[#49372F]">
                                    ${formatRupiah(transaction.payment_amount)}
                                </span>
                            </div>
                        </div>

                        <div class="mt-5">
                            <p class="mb-3 text-center text-sm font-semibold text-[#49372F]">
                                Pilih Ukuran Struk
                            </p>

                            <div class="grid grid-cols-2 gap-3">

                                <button type="button"
                                        data-paper="58"
                                        class="rounded-xl border border-[#D8C7B6] px-3 py-3 text-sm font-bold text-[#49372F] transition hover:bg-[#FAF7F2]">
                                    <span class="block text-lg">🧾</span>
                                    Struk 58 mm
                                </button>

                                <button type="button"
                                        data-paper="80"
                                        class="rounded-xl border border-[#D8C7B6] px-3 py-3 text-sm font-bold text-white bg-[#49372F] transition hover:bg-[#3B2A23]">
                                    <span class="block text-lg">🧾</span>
                                    Struk 80 mm
                                </button>

                            </div>
                        </div>

                        <button type="button"
                                id="newTransactionButton"
                                class="mt-4 w-full rounded-xl bg-[#A88769] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#8F7057]">
                            + Transaksi Baru
                        </button>

                        <button type="button"
                                id="closeSuccessModal"
                                class="mt-2 w-full rounded-xl px-4 py-2 text-sm font-medium text-[#8B7769] hover:bg-[#FAF7F2]">
                            Tutup
                        </button>

                    </div>
                `;

                document.body.appendChild(modal);

                // Cetak struk sesuai ukuran kertas.
                modal.querySelectorAll('[data-paper]').forEach(button => {
                    button.addEventListener('click', function () {
                        const paper = this.dataset.paper;
                        const url = `${receiptUrl}?paper=${paper}`;

                        window.open(url, '_blank');
                    });
                });

                // Memulai transaksi baru.
                modal.querySelector('#newTransactionButton').addEventListener('click', function () {
                    window.location.reload();
                });

                // Menutup modal.
                modal.querySelector('#closeSuccessModal').addEventListener('click', function () {
                    modal.remove();
                });
            }

            const saveTransactionButton = document.getElementById('saveTransactionButton');
            const checkoutValidation = document.getElementById('checkoutValidation');

            function showCheckoutError(message) {
                if (!checkoutValidation) return;

                checkoutValidation.textContent = message;
                checkoutValidation.classList.remove('hidden');
            }

            function clearCheckoutError() {
                if (!checkoutValidation) return;

                checkoutValidation.textContent = '';
                checkoutValidation.classList.add('hidden');
            }

            if (saveTransactionButton) {
                saveTransactionButton.addEventListener('click', async function () {
                    if (this.disabled) return;

                    clearCheckoutError();

                    const amounts = getCheckoutAmounts();
                    const currentMethod = paymentMethod?.value || 'cash';
                    const currentCash = Math.max(0, Number(cashReceived?.value) || 0);

                    const hasInvalidService = cart.some(item =>
                        item.type === 'service' && item.employees.length === 0
                    );

                    if (hasInvalidService) {
                        showCheckoutError('Setiap layanan wajib memiliki minimal satu stylist.');
                        return;
                    }

                    if (currentMethod === 'cash' && currentCash < amounts.total) {
                        showCheckoutError('Uang yang diterima belum mencukupi total pembayaran.');
                        return;
                    }

                    const payload = {
                        booking_id: selectedBookingId || null,
                        customer_id: selectedBookingId
                            ? null
                            : (customerSelect?.value || null),
                        customer_name: (walkInName?.value || '').trim() || null,
                        customer_phone: (walkInPhone?.value || '').trim() || null,

                        items: cart.map(item => ({
                            type: item.type,
                            id: item.id,
                            priceId: item.priceId,
                            bookingItemId: item.bookingItemId || null,
                            quantity: item.quantity,
                            employees: item.employees
                        })),

                        payment_method: currentMethod,
                        cash_received: currentMethod === 'cash' ? currentCash : null,
                        manual_discount: selectedBookingId
                            ? 0
                            : Math.max(0, Number(manualDiscountInput?.value) || 0),
                        reference_number: (document.getElementById('paymentReference')?.value || '').trim(),
                        notes: (document.getElementById('transactionNotes')?.value || '').trim()
                    };

                    const originalText = this.textContent;

                    this.disabled = true;
                    this.textContent = 'Menyimpan transaksi...';
                    this.classList.add('cursor-wait');

                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

                        if (!csrfToken) {
                            throw new Error('Token keamanan tidak ditemukan. Muat ulang halaman POS.');
                        }

                        const response = await fetch(@json(route('pos.checkout')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify(payload)
                        });

                        const result = await response.json();

                        if (!response.ok) {
                            if (result.errors) {
                                const messages = Object.values(result.errors).flat();
                                throw new Error(messages.join('\n'));
                            }

                            throw new Error(
                                result.message || 'Transaksi gagal disimpan.'
                            );
                        }

                        if (
                            !result.transaction ||
                            !result.transaction.id ||
                            !result.transaction.transaction_number
                        ) {
                            throw new Error(
                                'Respons transaksi tidak lengkap. Periksa kembali data transaksi.'
                            );
                        }

                        // Tutup modal checkout.
                        closeCheckoutModal();

                        // Tampilkan pilihan cetak struk.
                        showTransactionSuccess(result);

                    } catch (error) {
                        showCheckoutError(error.message || 'Terjadi kesalahan saat menyimpan transaksi.');

                        this.disabled = false;
                        this.textContent = originalText;
                        this.classList.remove('cursor-wait');

                        updateSaveButtonState();
                    }
                });
            }

            renderCart();
        });
    </script>
</x-app-layout>
