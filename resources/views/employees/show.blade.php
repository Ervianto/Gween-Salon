<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Detail Karyawan
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Informasi lengkap karyawan Gween Salon.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Tombol Navigasi Atas --}}
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('employees.index') }}"
                   style="background-color: #FFFFFF; color: #3B2A23; border-color: #C8B6A6;"
                   class="inline-flex items-center justify-center rounded-xl border border-[#C8B6A6] bg-white px-5 py-2.5 text-sm font-semibold text-[#3B2A23] shadow-xs transition hover:bg-[#F8F4EF]">
                    ← Kembali
                </a>

                <a href="{{ route('employees.edit', $employee) }}"
                   style="background-color: #5B392B; color: #FFFFFF;"
                   class="inline-flex items-center justify-center rounded-xl bg-[#5B392B] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#43291F]">
                    Edit Karyawan
                </a>
            </div>

            {{-- Kartu Detail --}}
            <div class="overflow-hidden rounded-2xl border border-[#DFD2C5] bg-white shadow-sm">

                <div class="border-b border-[#E8DED4] bg-[#F3ECE4] p-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-[#2E1F18]">
                                {{ $employee->user->name }}
                            </h3>
                            <p class="mt-1 text-sm font-medium text-[#6E5A4F]">
                                {{ $employee->position }}
                            </p>
                        </div>

                        <div>
                            @if ($employee->status === 'active')
                                <span style="background-color: #DCFCE7; color: #166534;"
                                      class="inline-flex items-center rounded-full border border-emerald-300 bg-emerald-100 px-3.5 py-1 text-xs font-bold text-emerald-800">
                                    Aktif
                                </span>
                            @else
                                <span style="background-color: #FEE2E2; color: #991B1B;"
                                      class="inline-flex items-center rounded-full border border-rose-300 bg-rose-100 px-3.5 py-1 text-xs font-bold text-rose-800">
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid gap-6 p-6 sm:grid-cols-2">

                    <div class="rounded-xl bg-[#FCF9F6] p-4 border border-[#F0E7DE]">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Kode Karyawan</p>
                        <p class="mt-1.5 text-sm font-semibold text-[#2E1F18]">
                            {{ $employee->employee_code }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#FCF9F6] p-4 border border-[#F0E7DE]">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Nama Lengkap</p>
                        <p class="mt-1.5 text-sm font-semibold text-[#2E1F18]">
                            {{ $employee->user->name }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#FCF9F6] p-4 border border-[#F0E7DE]">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Email Login</p>
                        <p class="mt-1.5 text-sm font-semibold text-[#2E1F18]">
                            {{ $employee->user->email }}
                        </p>
                    </div>

                    {{-- Username Login --}}
                    <div class="rounded-xl bg-[#FCF9F6] p-4 border border-[#F0E7DE]">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Username Login</p>
                        <p class="mt-1.5 text-sm font-semibold text-[#2E1F18]">
                            {{ $employee->user->username }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#FCF9F6] p-4 border border-[#F0E7DE]">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Nomor Telepon</p>
                        <p class="mt-1.5 text-sm font-semibold text-[#2E1F18]">
                            {{ $employee->phone ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#FCF9F6] p-4 border border-[#F0E7DE]">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Jabatan</p>
                        <p class="mt-1.5 text-sm font-semibold text-[#2E1F18]">
                            {{ $employee->position }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#FCF9F6] p-4 border border-[#F0E7DE]">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Tanggal Bergabung</p>
                        <p class="mt-1.5 text-sm font-semibold text-[#2E1F18]">
                            {{ $employee->hire_date?->format('d/m/Y') ?? '-' }}
                        </p>
                    </div>

                    {{-- Gaji Pokok --}}
                    <div class="rounded-xl bg-[#FBF6F0] p-5 border border-[#E5D5C5] flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Gaji Pokok</p>
                        </div>
                        <p class="mt-2 text-lg font-bold text-[#3B2A23]">
                            Rp {{ number_format((float) $employee->basic_salary, 0, ',', '.') }}
                        </p>
                    </div>

                    {{-- Alamat --}}
                    <div class="rounded-xl bg-[#FCF9F6] p-5 border border-[#F0E7DE]">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#7A6254]">Alamat</p>
                        <p class="mt-2 text-sm font-medium leading-relaxed text-[#2E1F18] whitespace-pre-line">
                            {{ $employee->address ?: '-' }}
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>