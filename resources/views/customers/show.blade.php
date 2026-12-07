
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Detail Pelanggan
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Informasi lengkap pelanggan Gween Hair & Beauty Studio
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="mb-5 rounded-xl bg-green-50 border border-green-200 px-5 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- HEADER DETAIL --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

                <div>
                    <h3 class="text-lg font-bold text-[#49372F]">
                        Profil Pelanggan
                    </h3>
                    <p class="text-sm text-[#8B776B] mt-1">
                        Kode pelanggan: {{ $customer->customer_code }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">

                    <a href="{{ route('customers.index') }}"
                       class="px-4 py-2.5 rounded-xl border border-[#D8C7B5] text-[#6E5A4F] text-sm font-semibold hover:bg-[#F3EADF] transition">
                        Kembali
                    </a>

                    <a href="{{ route('customers.edit', $customer) }}"
                       class="px-4 py-2.5 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#382820] transition">
                        ✎ Edit Pelanggan
                    </a>

                </div>

            </div>

            {{-- PROFIL UTAMA --}}
            <div class="bg-white rounded-2xl border border-[#E8DCCB] shadow-sm overflow-hidden mb-6">

                <div class="bg-[#FAF7F2] px-6 py-6 border-b border-[#F0E7DC]">

                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                        <div class="w-20 h-20 rounded-2xl bg-[#E8DCCB] flex items-center justify-center text-4xl text-[#49372F] font-bold">
                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                        </div>

                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-[#49372F]">
                                {{ $customer->name }}
                            </h3>

                            <p class="text-sm text-[#8B776B] mt-1">
                                {{ $customer->customer_code }}
                            </p>

                            <div class="mt-3">
                                @if($customer->is_active)
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                        ● Pelanggan Aktif
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                        ● Pelanggan Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>

                </div>

                {{-- INFORMASI --}}
                <div class="p-6">

                    <h4 class="font-bold text-[#49372F] mb-5">
                        Informasi Pribadi
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6">

                        <div>
                            <p class="text-xs text-[#A8998C] mb-1">
                                Nama Lengkap
                            </p>
                            <p class="text-sm font-semibold text-[#49372F]">
                                {{ $customer->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#A8998C] mb-1">
                                Nomor HP / WhatsApp
                            </p>
                            <p class="text-sm font-semibold text-[#49372F]">
                                {{ $customer->phone ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#A8998C] mb-1">
                                Email
                            </p>
                            <p class="text-sm font-semibold text-[#49372F]">
                                {{ $customer->email ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#A8998C] mb-1">
                                Tanggal Lahir
                            </p>
                            <p class="text-sm font-semibold text-[#49372F]">
                                {{ $customer->birth_date ? $customer->birth_date->translatedFormat('d F Y') : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#A8998C] mb-1">
                                Jenis Kelamin
                            </p>
                            <p class="text-sm font-semibold text-[#49372F]">
                                {{ $customer->gender === 'male' ? 'Laki-laki' : ($customer->gender === 'female' ? 'Perempuan' : '-') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#A8998C] mb-1">
                                Tanggal Terdaftar
                            </p>
                            <p class="text-sm font-semibold text-[#49372F]">
                                {{ $customer->created_at->translatedFormat('d F Y') }}
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <p class="text-xs text-[#A8998C] mb-1">
                                Alamat
                            </p>
                            <p class="text-sm font-semibold text-[#49372F] whitespace-pre-line">
                                {{ $customer->address ?: '-' }}
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- CATATAN --}}
            <div class="bg-white rounded-2xl border border-[#E8DCCB] shadow-sm p-6 mb-6">

                <h4 class="font-bold text-[#49372F] mb-3">
                    Catatan Pelanggan
                </h4>

                @if($customer->notes)
                    <div class="rounded-xl bg-[#FAF7F2] p-4 text-sm text-[#6E5A4F] whitespace-pre-line">
                        {{ $customer->notes }}
                    </div>
                @else
                    <p class="text-sm text-[#A8998C]">
                        Belum ada catatan khusus untuk pelanggan ini.
                    </p>
                @endif

            </div>

            {{-- RIWAYAT TRANSAKSI --}}
            <div class="bg-white rounded-2xl border border-[#E8DCCB] shadow-sm p-6 mb-6">

                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h4 class="font-bold text-[#49372F]">
                            Riwayat Kunjungan & Transaksi
                        </h4>
                        <p class="text-xs text-[#A8998C] mt-1">
                            Riwayat akan terhubung otomatis setelah modul Booking dan POS dibuat.
                        </p>
                    </div>

                    <span class="text-2xl">▤</span>
                </div>

                <div class="mt-5 rounded-xl bg-[#FAF7F2] border border-dashed border-[#D8C7B5] p-8 text-center">

                    <div class="text-3xl mb-3">♙</div>

                    <p class="text-sm font-semibold text-[#49372F]">
                        Riwayat Transaksi Belum Tersedia
                    </p>

                    <p class="text-xs text-[#A8998C] mt-2">
                        Data kunjungan dan transaksi pelanggan akan muncul di bagian ini setelah integrasi POS selesai.
                    </p>

                </div>

            </div>

            {{-- AKSI STATUS --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">

                <p class="text-xs text-[#A8998C]">
                    Terakhir diperbarui:
                    {{ $customer->updated_at->translatedFormat('d F Y H:i') }}
                </p>

                <form action="{{ route('customers.toggle-status', $customer) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin mengubah status pelanggan ini?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl text-sm font-semibold transition
                            {{ $customer->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">

                        {{ $customer->is_active ? 'Nonaktifkan Pelanggan' : 'Aktifkan Pelanggan' }}

                    </button>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
