
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Edit Pelanggan
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Perbarui informasi pelanggan Gween Hair & Beauty Studio
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- ERROR VALIDASI --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4">
                    <p class="font-semibold text-red-700 mb-2">
                        Terdapat kesalahan pada pengisian data:
                    </p>

                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('customers.update', $customer) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="bg-white rounded-2xl border border-[#E8DCCB] shadow-sm overflow-hidden">

                    {{-- HEADER FORM --}}
                    <div class="px-6 py-5 border-b border-[#F0E7DC] bg-[#FAF7F2]">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                            <div>
                                <h3 class="text-lg font-bold text-[#49372F]">
                                    Informasi Pelanggan
                                </h3>

                                <p class="text-sm text-[#8B776B] mt-1">
                                    Kode pelanggan: {{ $customer->customer_code }}
                                </p>
                            </div>

                            @if($customer->is_active)
                                <span class="inline-flex w-fit px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex w-fit px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                    Nonaktif
                                </span>
                            @endif

                        </div>

                    </div>

                    <div class="p-6 space-y-6">

                        {{-- IDENTITAS --}}
                        <div>

                            <h4 class="text-sm font-bold text-[#49372F] mb-4">
                                Identitas Pelanggan
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                {{-- NAMA --}}
                                <div class="md:col-span-2">

                                    <label for="name" class="block text-sm font-semibold text-[#6E5A4F] mb-2">
                                        Nama Lengkap <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        id="name"
                                        value="{{ old('name', $customer->name) }}"
                                        required
                                        maxlength="150"
                                        placeholder="Masukkan nama lengkap pelanggan"
                                        class="w-full rounded-xl border-[#E5D8C9] focus:border-[#A88769] focus:ring-[#A88769] text-sm"
                                    >

                                    @error('name')
                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                {{-- NOMOR HP --}}
                                <div>

                                    <label for="phone" class="block text-sm font-semibold text-[#6E5A4F] mb-2">
                                        Nomor HP / WhatsApp
                                    </label>

                                    <input
                                        type="tel"
                                        name="phone"
                                        id="phone"
                                        value="{{ old('phone', $customer->phone) }}"
                                        maxlength="20"
                                        placeholder="Contoh: 081234567890"
                                        class="w-full rounded-xl border-[#E5D8C9] focus:border-[#A88769] focus:ring-[#A88769] text-sm"
                                    >

                                    <p class="text-xs text-[#A8998C] mt-1">
                                        Nomor HP digunakan untuk komunikasi dan informasi booking.
                                    </p>

                                    @error('phone')
                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                {{-- EMAIL --}}
                                <div>

                                    <label for="email" class="block text-sm font-semibold text-[#6E5A4F] mb-2">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        value="{{ old('email', $customer->email) }}"
                                        maxlength="150"
                                        placeholder="Contoh: pelanggan@email.com"
                                        class="w-full rounded-xl border-[#E5D8C9] focus:border-[#A88769] focus:ring-[#A88769] text-sm"
                                    >

                                    @error('email')
                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                {{-- TANGGAL LAHIR --}}
                                <div>

                                    <label for="birth_date" class="block text-sm font-semibold text-[#6E5A4F] mb-2">
                                        Tanggal Lahir
                                    </label>

                                    <input
                                        type="date"
                                        name="birth_date"
                                        id="birth_date"
                                        value="{{ old('birth_date', $customer->birth_date?->format('Y-m-d')) }}"
                                        max="{{ date('Y-m-d') }}"
                                        class="w-full rounded-xl border-[#E5D8C9] focus:border-[#A88769] focus:ring-[#A88769] text-sm"
                                    >

                                    @error('birth_date')
                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                {{-- JENIS KELAMIN --}}
                                <div>

                                    <label for="gender" class="block text-sm font-semibold text-[#6E5A4F] mb-2">
                                        Jenis Kelamin
                                    </label>

                                    <select
                                        name="gender"
                                        id="gender"
                                        class="w-full rounded-xl border-[#E5D8C9] focus:border-[#A88769] focus:ring-[#A88769] text-sm">

                                        <option value="">Pilih jenis kelamin</option>

                                        <option value="female"
                                            {{ old('gender', $customer->gender) === 'female' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>

                                        <option value="male"
                                            {{ old('gender', $customer->gender) === 'male' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>

                                    </select>

                                    @error('gender')
                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        <div class="border-t border-[#F0E7DC]"></div>

                        {{-- INFORMASI TAMBAHAN --}}
                        <div>

                            <h4 class="text-sm font-bold text-[#49372F] mb-4">
                                Informasi Tambahan
                            </h4>

                            <div class="space-y-5">

                                {{-- ALAMAT --}}
                                <div>

                                    <label for="address" class="block text-sm font-semibold text-[#6E5A4F] mb-2">
                                        Alamat
                                    </label>

                                    <textarea
                                        name="address"
                                        id="address"
                                        rows="3"
                                        placeholder="Masukkan alamat pelanggan"
                                        class="w-full rounded-xl border-[#E5D8C9] focus:border-[#A88769] focus:ring-[#A88769] text-sm">{{ old('address', $customer->address) }}</textarea>

                                    @error('address')
                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                                {{-- CATATAN --}}
                                <div>

                                    <label for="notes" class="block text-sm font-semibold text-[#6E5A4F] mb-2">
                                        Catatan Pelanggan
                                    </label>

                                    <textarea
                                        name="notes"
                                        id="notes"
                                        rows="3"
                                        placeholder="Contoh: Alergi produk tertentu, preferensi layanan, atau catatan khusus lainnya."
                                        class="w-full rounded-xl border-[#E5D8C9] focus:border-[#A88769] focus:ring-[#A88769] text-sm">{{ old('notes', $customer->notes) }}</textarea>

                                    @error('notes')
                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- FOOTER FORM --}}
                    <div class="px-6 py-5 bg-[#FAF7F2] border-t border-[#F0E7DC] flex flex-col sm:flex-row justify-between gap-3">

                        <a href="{{ route('customers.show', $customer) }}"
                           class="px-6 py-3 rounded-xl border border-[#D8C7B5] text-[#6E5A4F] text-sm font-semibold text-center hover:bg-[#F0E7DC] transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-7 py-3 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#382820] transition">
                            Simpan Perubahan
                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>
