
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Detail Booking
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Informasi reservasi dan antrean pelanggan Gween Salon
                </p>
            </div>

            <a href="{{ route('bookings.index') }}"
                class="px-4 py-2 rounded-xl border border-[#D6C3AD] text-[#49372F] text-sm font-semibold hover:bg-[#FAF7F2]">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="rounded-xl bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- INFORMASI UTAMA --}}
        <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div>
                    <p class="text-sm text-[#8B786B]">Kode Booking</p>
                    <h3 class="text-2xl font-bold text-[#49372F] mt-1">
                        {{ $booking->booking_code }}
                    </h3>

                    <p class="text-sm text-[#8B786B] mt-2">
                        Nomor Antrean:
                        <strong class="text-[#49372F]">
                            {{ $booking->queue_number ?? '-' }}
                        </strong>
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @php
                        $statusStyles = [
                            'upcoming' => 'bg-blue-50 text-blue-700',
                            'in_progress' => 'bg-amber-50 text-amber-700',
                            'completed' => 'bg-green-50 text-green-700',
                            'cancelled' => 'bg-red-50 text-red-700',
                            'no_show' => 'bg-gray-100 text-gray-600',
                        ];

                        $statusLabels = [
                            'upcoming' => 'Menunggu',
                            'in_progress' => 'Sedang Dikerjakan',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            'no_show' => 'Tidak Hadir',
                        ];
                    @endphp

                    <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusStyles[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                    </span>

                    <span class="px-4 py-2 rounded-full text-sm font-semibold bg-[#F5EEE5] text-[#49372F]">
                        {{ $booking->booking_type === 'walk_in' ? 'Walk-In' : 'Booking' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- INFORMASI PELANGGAN DAN JADWAL --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6">
                <h3 class="text-lg font-bold text-[#49372F] mb-5">
                    Informasi Pelanggan
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-[#9B897C]">Nama Pelanggan</p>
                        <p class="font-semibold text-[#49372F]">
                            {{ $booking->customer_name ?: 'Pelanggan Umum' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#9B897C]">Nomor WhatsApp</p>
                        <p class="font-semibold text-[#49372F]">
                            {{ $booking->customer_phone ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#9B897C]">Data Pelanggan Terdaftar</p>
                        <p class="font-semibold text-[#49372F]">
                            {{ $booking->customer ? 'Terdaftar di CRM' : 'Tidak dicatat' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6">
                <h3 class="text-lg font-bold text-[#49372F] mb-5">
                    Informasi Kunjungan
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-[#9B897C]">Tanggal</p>
                        <p class="font-semibold text-[#49372F]">
                            {{ $booking->booking_date->translatedFormat('l, d F Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#9B897C]">Jam Mulai</p>
                        <p class="font-semibold text-[#49372F]">
                            {{ $booking->start_time ? substr($booking->start_time, 0, 5) : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#9B897C]">Estimasi Selesai</p>
                        <p class="font-semibold text-[#49372F]">
                            {{ $booking->end_time ? substr($booking->end_time, 0, 5) : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#9B897C]">Petugas Input</p>
                        <p class="font-semibold text-[#49372F]">
                            {{ $booking->creator->name ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- DAFTAR LAYANAN --}}
        <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6">
            <h3 class="text-lg font-bold text-[#49372F] mb-5">
                Layanan dan Stylist
            </h3>

            <div class="space-y-4">
                @foreach ($booking->items as $index => $item)
                    <div class="border border-[#EDE5DC] rounded-xl p-5">
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-3">
                            <div>
                                <p class="text-xs text-[#9B897C]">
                                    Layanan {{ $index + 1 }}
                                </p>

                                <h4 class="text-base font-bold text-[#49372F] mt-1">
                                    {{ $item->service_name }}
                                </h4>

                                <p class="text-sm text-[#8B786B] mt-1">
                                    {{ $item->price_tier === 'owner' ? 'Owner' : 'Stylist' }}

                                    @if ($item->hair_length !== 'none')
                                        · Rambut {{ ucfirst($item->hair_length) }}
                                    @endif

                                    · {{ $item->duration_minutes }} menit
                                    · Jumlah {{ $item->quantity }}
                                </p>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-xs text-[#9B897C]">Subtotal</p>
                                <p class="font-bold text-[#49372F] text-lg">
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-[#EDE5DC]">
                            <p class="text-xs text-[#9B897C] mb-2">
                                Stylist yang Menangani
                            </p>

                            <div class="flex flex-wrap gap-2">
                                @forelse ($item->employees as $assignment)
                                    <span class="px-3 py-1.5 rounded-lg bg-[#F5EEE5] text-[#49372F] text-sm font-medium">
                                        {{ $assignment->employee->user->name ?? $assignment->employee->employee_code ?? 'Stylist' }}
                                    </span>
                                @empty
                                    <span class="text-sm text-gray-400">
                                        Belum ada stylist
                                    </span>
                                @endforelse
                            </div>
                        </div>

                        @if ($item->notes)
                            <p class="text-sm text-[#8B786B] mt-3">
                                Catatan: {{ $item->notes }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- RINGKASAN PEMBAYARAN --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- CATATAN KUNJUNGAN --}}
            <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6">
                <h3 class="text-lg font-bold text-[#49372F] mb-5">
                    Catatan Kunjungan
                </h3>

                <p class="text-sm text-[#6E5A4F] whitespace-pre-line">
                    {{ $booking->notes ?: 'Tidak ada catatan tambahan.' }}
                </p>
            </div>

            {{-- RINGKASAN TAGIHAN --}}
            <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6">
                <h3 class="text-lg font-bold text-[#49372F] mb-5">
                    Ringkasan Tagihan
                </h3>

                <div class="space-y-3 text-sm">

                    <div class="flex justify-between">
                        <span class="text-[#8B786B]">Subtotal</span>
                        <span class="font-semibold text-[#49372F]">
                            Rp{{ number_format($booking->subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-[#8B786B]">Diskon</span>
                        <span class="font-semibold text-[#49372F]">
                            Rp{{ number_format($booking->discount_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="border-t border-[#EDE5DC] pt-3 flex justify-between">
                        <span class="font-bold text-[#49372F]">Total Tagihan</span>
                        <span class="font-bold text-lg text-[#49372F]">
                            Rp{{ number_format($booking->total_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-[#8B786B]">Sudah Dibayar / DP</span>
                        <span class="font-semibold text-green-700">
                            Rp{{ number_format($booking->total_paid, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="border-t border-[#EDE5DC] pt-3 flex justify-between">
                        <span class="font-bold text-[#49372F]">Sisa Pembayaran</span>
                        <span class="font-bold text-lg text-red-600">
                            Rp{{ number_format($booking->remaining_payment, 0, ',', '.') }}
                        </span>
                    </div>

                </div>

                {{-- STATUS DP --}}
                @if ($booking->payments->isNotEmpty())
                    <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4">
                        <div class="flex items-center gap-2">
                            <span class="text-green-700 font-bold">✓</span>
                            <p class="font-semibold text-green-800">
                                DP Sudah Dibayarkan
                            </p>
                        </div>

                        <p class="mt-2 text-sm text-green-700">
                            Nominal DP:
                            <strong>
                                Rp{{ number_format($booking->deposit_amount, 0, ',', '.') }}
                            </strong>
                        </p>

                        @foreach ($booking->payments as $payment)
                            <div class="mt-2 text-xs text-green-700">
                                <p>
                                    Metode:
                                    {{ strtoupper($payment->payment_method) }}
                                </p>

                                <p>
                                    Tanggal:
                                    {{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}
                                </p>
                            </div>
                        @endforeach

                        <p class="mt-3 text-xs text-green-700">
                            Pembayaran berikutnya dilakukan melalui POS saat checkout.
                        </p>
                    </div>
                @else
                    <div class="mt-5 rounded-xl border border-yellow-200 bg-yellow-50 p-4">
                        <div class="flex items-center gap-2">
                            <span class="text-yellow-700 font-bold">!</span>
                            <p class="font-semibold text-yellow-800">
                                Belum Ada Pembayaran DP
                            </p>
                        </div>

                        <p class="mt-1 text-xs text-yellow-700">
                            Booking ini belum menerima pembayaran uang muka.
                        </p>
                    </div>
                @endif

            </div>
        </div>

        {{-- RIWAYAT PEMBAYARAN --}}
        <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6">
            <h3 class="text-lg font-bold text-[#49372F] mb-5">
                Riwayat Pembayaran
            </h3>

            @if ($booking->payments->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-[#EDE5DC] text-left text-[#8B786B]">
                                <th class="py-3 pr-4">Tanggal</th>
                                <th class="py-3 pr-4">Metode</th>
                                <th class="py-3 pr-4">Referensi</th>
                                <th class="py-3 text-right">Jumlah</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($booking->payments as $payment)
                                <tr class="border-b border-[#F3EEE8]">
                                    <td class="py-3 pr-4">
                                        {{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>
                                    <td class="py-3 pr-4 uppercase">
                                        {{ $payment->payment_method }}
                                    </td>
                                    <td class="py-3 pr-4">
                                        {{ $payment->reference_number ?: '-' }}
                                    </td>
                                    <td class="py-3 text-right font-semibold">
                                        Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-[#9B897C]">
                    Belum ada pembayaran yang dicatat.
                </p>
            @endif
        </div>

        {{-- FORM TAMBAH PEMBAYARAN --}}
        @if (
            in_array($booking->status, ['upcoming', 'in_progress'])
            && $booking->payments->isEmpty()
            && $booking->remaining_payment > 0
        )
            <div class="bg-white rounded-2xl shadow-sm border border-[#EDE5DC] p-6 mt-6">

                <div class="mb-5">
                    <h3 class="text-lg font-bold text-[#49372F]">
                        Catat Pembayaran
                    </h3>
                    <p class="text-sm text-[#8A786B] mt-1">
                        Catat DP atau pembayaran pelanggan.
                    </p>
                </div>

                <div class="mb-5 rounded-xl bg-[#F4EDE5] p-4">
                    <p class="text-sm text-[#6E5A4F]">Sisa Tagihan</p>
                    <p class="text-2xl font-bold text-[#49372F]">
                        Rp {{ number_format($booking->remaining_payment, 0, ',', '.') }}
                    </p>
                </div>

                <form method="POST" action="{{ route('bookings.payments.store', $booking) }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Jumlah Pembayaran
                            </label>
                            <input
                                type="number"
                                name="amount"
                                min="1"
                                max="{{ $booking->remaining_payment }}"
                                step="1"
                                required
                                placeholder="Masukkan nominal pembayaran"
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Metode Pembayaran
                            </label>
                            <select
                                name="payment_method"
                                required
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                                <option value="">-- Pilih metode --</option>
                                <option value="cash">Tunai</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                                <option value="debit">Kartu Debit</option>
                                <option value="credit">Kartu Kredit</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Nomor Referensi
                            </label>
                            <input
                                type="text"
                                name="reference_number"
                                placeholder="Opsional"
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#49372F] mb-2">
                                Catatan Pembayaran
                            </label>
                            <input
                                type="text"
                                name="notes"
                                placeholder="Contoh: DP booking"
                                class="w-full rounded-xl border-[#DED3C8] focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                    </div>

                    <div class="mt-6 flex justify-end">
                        <button
                            type="submit"
                            class="px-6 py-3 rounded-xl bg-[#49372F] text-white font-semibold hover:bg-[#3B2A23]"
                        >
                            Simpan Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- AKSI BOOKING --}}
        <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm p-6">
            <h3 class="text-lg font-bold text-[#49372F] mb-4">
                Aksi Booking
            </h3>

            <div class="flex flex-wrap gap-3">

                @if ($booking->status === 'upcoming')
                    <a href="{{ route('bookings.edit', $booking) }}"
                        class="px-5 py-2.5 rounded-xl bg-[#E8DCCB] text-[#49372F] font-semibold text-sm hover:bg-[#D6C3AD]">
                        Edit Booking
                    </a>

                    <form method="POST" action="{{ route('bookings.update-status', $booking) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="in_progress">

                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#49372F] text-white font-semibold text-sm hover:bg-[#3B2A23]">
                            Mulai Pelayanan
                        </button>
                    </form>

                    <form method="POST" action="{{ route('bookings.update-status', $booking) }}"
                        onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">

                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl border border-red-200 text-red-600 font-semibold text-sm hover:bg-red-50">
                            Batalkan
                        </button>
                    </form>

                    <form method="POST" action="{{ route('bookings.update-status', $booking) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="no_show">

                        <button type="submit"
                            onclick="return confirm('Tandai pelanggan sebagai tidak hadir?')"
                            class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-semibold text-sm hover:bg-gray-50">
                            Tidak Hadir
                        </button>
                    </form>

                @elseif ($booking->status === 'in_progress')
                    <form method="POST" action="{{ route('bookings.update-status', $booking) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">

                        <button type="submit"
                            onclick="return confirm('Tandai pelayanan sudah selesai?')"
                            class="px-5 py-2.5 rounded-xl bg-green-700 text-white font-semibold text-sm hover:bg-green-800">
                            Selesaikan Pelayanan
                        </button>
                    </form>
                @endif

            </div>

            <p class="text-xs text-[#9B897C] mt-4">
                Fitur pembayaran dan pemindahan transaksi ke kasir akan kita integrasikan pada tahap POS.
            </p>
        </div>

    </div>
</x-app-layout>
