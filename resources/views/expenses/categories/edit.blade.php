
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Edit Kategori Pengeluaran
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Perbarui informasi kategori {{ $expenseCategory->name }}
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <form action="{{ route('expense-categories.update', $expenseCategory) }}" method="POST"
                class="rounded-2xl border border-[#E8DDD5] bg-white p-6 shadow-sm space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="name"
                        value="{{ old('name', $expenseCategory->name) }}"
                        required
                        class="w-full rounded-xl border-[#E8DDD5] focus:border-[#A88769] focus:ring-[#A88769]">

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                        Deskripsi
                    </label>

                    <textarea name="description" rows="4"
                        class="w-full rounded-xl border-[#E8DDD5] focus:border-[#A88769] focus:ring-[#A88769]">{{ old('description', $expenseCategory->description) }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#3B2A23]">
                        Status
                    </label>

                    <select name="is_active" required
                        class="w-full rounded-xl border-[#E8DDD5] focus:border-[#A88769] focus:ring-[#A88769]">
                        <option value="1" @selected(old('is_active', $expenseCategory->is_active ? '1' : '0') == '1')>
                            Aktif
                        </option>
                        <option value="0" @selected(old('is_active', $expenseCategory->is_active ? '1' : '0') == '0')>
                            Nonaktif
                        </option>
                    </select>

                    @error('is_active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 border-t border-[#E8DDD5] pt-5">
                    <a href="{{ route('expense-categories.index') }}"
                        class="rounded-xl border border-[#E8DDD5] px-5 py-3 text-sm font-semibold text-[#6E5A4F] hover:bg-[#FAF7F4]">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-xl bg-[#6E4B3A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#3B2A23]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
