<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Manajemen Karyawan
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Kelola data karyawan dan akun login Gween Salon.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Header dan tombol tambah --}}
            <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <div>
                    <h3 class="text-lg font-bold text-[#3B2A23]">
                        Daftar Karyawan
                    </h3>
                    <p class="text-sm text-[#6E5A4F]">
                        Total {{ $employees->total() }} karyawan terdaftar.
                    </p>
                </div>

                <a href="{{ route('employees.create') }}"
                   style="background-color: #5B392B; color: #FFFFFF; width: auto;"
                   class="inline-flex w-fit shrink-0 items-center justify-center gap-2 rounded-xl bg-[#5B392B] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-[#43291F] focus:outline-none focus:ring-2 focus:ring-[#5B392B] focus:ring-offset-2">
                    <span class="text-base leading-none">+</span>
                    <span>Tambah Karyawan</span>
                </a>

            </div>

            {{-- Tabel karyawan --}}
            <div class="overflow-hidden rounded-2xl border border-[#DFD2C5] bg-white shadow-sm">

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[920px] border-collapse text-left text-sm">

                        <thead class="border-b border-[#E5D8CB] bg-[#F3ECE4] text-xs font-bold uppercase tracking-wider text-[#4A3228]">
                            <tr>
                                <th class="whitespace-nowrap px-4 py-3.5">Karyawan</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Kode</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Jabatan</th>
                                <th class="whitespace-nowrap px-4 py-3.5">No. Telepon</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Gaji Pokok</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Status</th>
                                <th class="whitespace-nowrap px-4 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EDE4DA]">

                            @forelse ($employees as $employee)

                                <tr class="transition hover:bg-[#FAF6F2]">

                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <div class="font-semibold text-[#2E1F18]">
                                            {{ $employee->user?->name ?? '-' }}
                                        </div>
                                        <div class="mt-0.5 text-xs text-[#6E5A4F]">
                                            {{ $employee->user?->email ?? '-' }}
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 font-medium text-[#3B2A23]">
                                        {{ $employee->employee_code }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-[#3B2A23]">
                                        {{ $employee->position }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-[#3B2A23]">
                                        {{ $employee->phone ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-[#2E1F18]">
                                        Rp {{ number_format((float) $employee->basic_salary, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        @if ($employee->status === 'active')
                                            <span style="background-color: #DCFCE7; color: #166534;"
                                                  class="inline-flex items-center rounded-full border border-emerald-300 bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">
                                                Aktif
                                            </span>
                                        @else
                                            <span style="background-color: #FEE2E2; color: #991B1B;"
                                                  class="inline-flex items-center rounded-full border border-rose-300 bg-rose-100 px-3 py-1 text-xs font-bold text-rose-800">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <div class="flex items-center justify-center gap-1.5">

                                            {{-- Tombol Detail --}}
                                            <a href="{{ route('employees.show', $employee) }}"
                                               style="background-color: #5B392B; color: #FFFFFF;"
                                               class="inline-flex items-center rounded-lg bg-[#5B392B] px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-[#43291F]">
                                                Detail
                                            </a>

                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('employees.edit', $employee) }}"
                                               style="background-color: #1D4ED8; color: #FFFFFF;"
                                               class="inline-flex items-center rounded-lg bg-blue-700 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-blue-800">
                                                Edit
                                            </a>

                                            {{-- Tombol Reset Password --}}
                                            @if ($employee->user)
                                                <button type="button"
                                                        data-open-reset-modal
                                                        data-reset-url="{{ route('employees.reset-password', $employee) }}"
                                                        data-employee-name="{{ $employee->user->name }}"
                                                        data-employee-email="{{ $employee->user->email }}"
                                                        style="background-color: #92400E; color: #FFFFFF;"
                                                        class="inline-flex cursor-pointer items-center rounded-lg bg-amber-800 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-amber-900">
                                                    Reset Password
                                                </button>
                                            @endif

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('employees.destroy', $employee) }}"
                                                  method="POST"
                                                  class="inline-block"
                                                  onsubmit="return confirm('PERINGATAN!\n\nYakin ingin menghapus karyawan {{ addslashes($employee->user?->name ?? 'ini') }} beserta akun login-nya? Data yang dihapus tidak dapat dikembalikan.')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        style="background-color: #991B1B; color: #FFFFFF;"
                                                        class="inline-flex cursor-pointer items-center rounded-lg bg-rose-800 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-rose-900">
                                                    Hapus
                                                </button>
                                            </form>

                                            {{-- Tombol Aktifkan / Nonaktifkan --}}
                                            <form action="{{ route('employees.toggle-status', $employee) }}"
                                                  method="POST"
                                                  class="inline-block"
                                                  onsubmit="return confirm('Yakin ingin mengubah status karyawan ini?')">
                                                @csrf
                                                @method('PATCH')

                                                @if ($employee->status === 'active')
                                                    <button type="submit"
                                                            style="background-color: #EA580C; color: #FFFFFF;"
                                                            class="inline-flex cursor-pointer items-center rounded-lg bg-orange-600 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-orange-700">
                                                        Nonaktifkan
                                                    </button>
                                                @else
                                                    <button type="submit"
                                                            style="background-color: #16A34A; color: #FFFFFF;"
                                                            class="inline-flex cursor-pointer items-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white shadow-2xs transition hover:bg-emerald-700">
                                                        Aktifkan
                                                    </button>
                                                @endif
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="text-[#6E5A4F]">
                                            <p class="text-base font-semibold text-[#3B2A23]">
                                                Belum ada data karyawan
                                            </p>
                                            <p class="mt-1 text-sm">
                                                Silakan tambahkan karyawan pertama Gween Salon.
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                @if ($employees->hasPages())
                    <div class="border-t border-[#EDE4DA] bg-[#FCF9F6] px-4 py-3">
                        {{ $employees->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>

    {{-- Modal Reset Password Karyawan --}}
    <div id="resetPasswordModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-[1px]"
         role="dialog"
         aria-modal="true"
         aria-labelledby="resetPasswordTitle">
        <div id="resetPasswordCard"
             class="w-full max-w-md overflow-hidden rounded-2xl border border-[#DFD2C5] bg-white shadow-2xl">

            <div class="flex items-start justify-between border-b border-[#EDE4DA] bg-[#F3ECE4] px-6 py-4">
                <div>
                    <h3 id="resetPasswordTitle" class="text-base font-bold text-[#2E1F18]">
                        Reset Password Karyawan
                    </h3>
                    <p id="resetEmployeeMeta" class="mt-0.5 text-xs text-[#6E5A4F]">
                        -
                    </p>
                </div>

                <button type="button"
                        id="closeResetPasswordModal"
                        title="Tutup"
                        class="rounded-lg p-1.5 text-[#6E5A4F] transition hover:bg-black/5 hover:text-[#2E1F18]">
                    ✕
                </button>
            </div>

            <form id="resetPasswordForm" method="POST" action="" class="space-y-4 p-6">
                @csrf
                @method('PATCH')

                <div id="resetPasswordMismatch"
                     class="hidden rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-700">
                    Konfirmasi password belum sama dengan password baru.
                </div>

                <div>
                    <label for="newPasswordInput" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#4A3228]">
                        Password Baru (min. 8 karakter)
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="newPasswordInput"
                               name="password"
                               required
                               minlength="8"
                               autocomplete="new-password"
                               placeholder="Masukkan password baru"
                               class="w-full rounded-xl border border-[#D8C7B6] px-3.5 py-2.5 pr-16 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">
                        <button type="button"
                                data-toggle-password="newPasswordInput"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-xs font-semibold text-[#6E5A4F] hover:bg-[#FAF6F2] hover:text-[#2E1F18]">
                            Lihat
                        </button>
                    </div>
                </div>

                <div>
                    <label for="confirmPasswordInput" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-[#4A3228]">
                        Konfirmasi Password Baru
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="confirmPasswordInput"
                               name="password_confirmation"
                               required
                               minlength="8"
                               autocomplete="new-password"
                               placeholder="Ulangi password baru"
                               class="w-full rounded-xl border border-[#D8C7B6] px-3.5 py-2.5 pr-16 text-sm text-[#2E1F18] focus:border-[#5B392B] focus:outline-none focus:ring-2 focus:ring-[#5B392B]/20">
                        <button type="button"
                                data-toggle-password="confirmPasswordInput"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-xs font-semibold text-[#6E5A4F] hover:bg-[#FAF6F2] hover:text-[#2E1F18]">
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 border-t border-[#EDE4DA] pt-4">
                    <button type="button"
                            id="cancelResetPasswordModal"
                            class="rounded-xl border border-[#D8C7B6] bg-white px-4 py-2 text-xs font-semibold text-[#4A3228] transition hover:bg-[#FAF6F2]">
                        Batal
                    </button>

                    <button type="submit"
                            style="background-color: #5B392B; color: #FFFFFF;"
                            class="rounded-xl bg-[#5B392B] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#43291F]">
                        Simpan Password Baru
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('resetPasswordModal');
            const form = document.getElementById('resetPasswordForm');
            const meta = document.getElementById('resetEmployeeMeta');
            const newPass = document.getElementById('newPasswordInput');
            const confirmPass = document.getElementById('confirmPasswordInput');
            const mismatchBox = document.getElementById('resetPasswordMismatch');
            const closeBtn = document.getElementById('closeResetPasswordModal');
            const cancelBtn = document.getElementById('cancelResetPasswordModal');

            if (!modal || !form) return;

            function openModal(url, name, email) {
                form.action = url;
                meta.textContent = `${name} (${email})`;
                newPass.value = '';
                confirmPass.value = '';
                newPass.type = 'password';
                confirmPass.type = 'password';
                mismatchBox.classList.add('hidden');

                document.querySelectorAll('[data-toggle-password]').forEach(btn => {
                    btn.textContent = 'Lihat';
                });

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(() => newPass.focus(), 50);
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                form.action = '';
                newPass.value = '';
                confirmPass.value = '';
                mismatchBox.classList.add('hidden');
            }

            document.querySelectorAll('[data-open-reset-modal]').forEach(button => {
                button.addEventListener('click', function () {
                    openModal(
                        this.dataset.resetUrl,
                        this.dataset.employeeName || 'Karyawan',
                        this.dataset.employeeEmail || '-'
                    );
                });
            });

            document.querySelectorAll('[data-toggle-password]').forEach(button => {
                button.addEventListener('click', function () {
                    const input = document.getElementById(this.dataset.togglePassword);
                    if (!input) return;
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    this.textContent = isPassword ? 'Sembunyi' : 'Lihat';
                });
            });

            function checkMatch() {
                if (!confirmPass.value) {
                    mismatchBox.classList.add('hidden');
                    return true;
                }
                const matches = newPass.value === confirmPass.value;
                mismatchBox.classList.toggle('hidden', matches);
                return matches;
            }

            newPass.addEventListener('input', checkMatch);
            confirmPass.addEventListener('input', checkMatch);

            form.addEventListener('submit', function (event) {
                if (newPass.value !== confirmPass.value) {
                    event.preventDefault();
                    mismatchBox.classList.remove('hidden');
                    confirmPass.focus();
                }
            });

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        });
    </script>

</x-app-layout>