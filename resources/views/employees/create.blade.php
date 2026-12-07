<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Tambah Karyawan
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Tambahkan data karyawan sekaligus buat akun login.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <form action="{{ route('employees.store') }}" method="POST">
                @csrf

                {{-- Error validasi --}}
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-800">
                        <p class="mb-2 font-bold">
                            Periksa kembali data yang kamu masukkan:
                        </p>

                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Informasi akun --}}
                <div class="mb-6 rounded-2xl border border-[#DFD2C5] bg-white p-6 shadow-sm">

                    <div class="mb-5 border-b border-[#EDE4DA] pb-4">
                        <h3 class="text-lg font-bold text-[#3B2A23]">
                            1. Informasi Akun Login
                        </h3>
                        <p class="mt-1 text-sm text-[#6E5A4F]">
                            Akun ini akan digunakan karyawan untuk masuk ke aplikasi.
                        </p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Nama Lengkap <span class="text-rose-600">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   placeholder="Masukkan nama lengkap"
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] placeholder:text-[#9A8578] shadow-2xs focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Email Login <span class="text-rose-600">*</span>
                            </label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   placeholder="nama@email.com"
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] placeholder:text-[#9A8578] shadow-2xs focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Password <span class="text-rose-600">*</span>
                            </label>
                            <input type="password"
                                   name="password"
                                   required
                                   minlength="8"
                                   autocomplete="new-password"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] placeholder:text-[#9A8578] shadow-2xs focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Konfirmasi Password <span class="text-rose-600">*</span>
                            </label>
                            <input type="password"
                                   name="password_confirmation"
                                   required
                                   minlength="8"
                                   autocomplete="new-password"
                                   placeholder="Ulangi password"
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] placeholder:text-[#9A8578] shadow-2xs focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">
                        </div>

                    </div>
                </div>

                {{-- Identitas karyawan --}}
                <div class="mb-6 rounded-2xl border border-[#DFD2C5] bg-white p-6 shadow-sm">

                    <div class="mb-5 border-b border-[#EDE4DA] pb-4">
                        <h3 class="text-lg font-bold text-[#3B2A23]">
                            2. Identitas Karyawan
                        </h3>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Kode Karyawan
                            </label>
                            <input type="text"
                                value="Dibuat otomatis oleh sistem"
                                disabled
                                class="w-full rounded-xl border-gray-200 bg-gray-100 text-gray-500">
                            <p class="mt-1 text-xs text-gray-400">
                                Kode akan dibuat otomatis setelah data disimpan.
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Nomor Telepon
                            </label>
                            <input type="text"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] placeholder:text-[#9A8578] shadow-2xs focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Alamat
                            </label>
                            <textarea name="address"
                                      rows="3"
                                      placeholder="Masukkan alamat karyawan"
                                      class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] placeholder:text-[#9A8578] shadow-2xs focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">{{ old('address') }}</textarea>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Jabatan <span class="text-rose-600">*</span>
                            </label>

                            <select name="position"
                                    required
                                    class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] shadow-2xs focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">

                                <option value="">Pilih Jabatan</option>

                                @foreach (['Kasir', 'Stylist', 'Therapist', 'Receptionist'] as $position)
                                    <option value="{{ $position }}"
                                        {{ old('position') === $position ? 'selected' : '' }}>
                                        {{ $position }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Tanggal Bergabung
                            </label>
                            <input type="date"
                                   name="hire_date"
                                   value="{{ old('hire_date') }}"
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] shadow-2xs focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">
                        </div>

                    </div>
                </div>

                {{-- Informasi gaji dan komisi --}}
                <div class="mb-6 rounded-2xl border border-[#DFD2C5] bg-white p-6 shadow-sm">

                    <div class="mb-5 border-b border-[#EDE4DA] pb-4">
                        <h3 class="text-lg font-bold text-[#3B2A23]">
                            3. Gaji dan Komisi
                        </h3>
                        <p class="mt-1 text-sm text-[#6E5A4F]">
                            Pengaturan komisi dapat disesuaikan oleh Owner.
                        </p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                                Gaji Pokok (Rp) <span class="text-rose-600">*</span>
                            </label>
                            <input type="number"
                                   name="basic_salary"
                                   value="{{ old('basic_salary', 0) }}"
                                   min="0"
                                   step="1000"
                                   required
                                   class="w-full rounded-xl border border-[#C8B6A6] bg-white px-4 py-2.5 text-sm text-[#2E1F18] shadow-2xs focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">
                        </div>

                    </div>
                </div>

                {{-- Tombol --}}
                <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                    <a href="{{ route('employees.index') }}"
                       style="background-color: #FFFFFF; color: #3B2A23; border-color: #C8B6A6;"
                       class="inline-flex items-center justify-center rounded-xl border border-[#C8B6A6] bg-white px-6 py-2.5 text-sm font-semibold text-[#3B2A23] shadow-2xs transition hover:bg-[#F8F4EF]">
                        Batal
                    </a>

                    <button type="submit"
                            style="background-color: #5B392B; color: #FFFFFF;"
                            class="inline-flex cursor-pointer items-center justify-center rounded-xl bg-[#5B392B] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#43291F] focus:outline-none focus:ring-2 focus:ring-[#5B392B] focus:ring-offset-2">
                        Simpan Karyawan
                    </button>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>