
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Edit Pengeluaran
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Perbarui informasi transaksi pengeluaran Gween Salon.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <form action="{{ route('expenses.update', $expense) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="bg-white rounded-2xl shadow-sm border border-[#E8DCCB] overflow-hidden">

                    {{-- HEADER --}}
                    <div class="p-6 border-b border-[#E8DCCB]">
                        <h3 class="text-lg font-bold text-[#3B2A23]">
                            Informasi Pengeluaran
                        </h3>

                        <p class="text-sm text-[#8B7768] mt-1">
                            Nomor transaksi:
                            <span class="font-semibold text-[#3B2A23]">
                                {{ $expense->expense_number }}
                            </span>
                        </p>
                    </div>

                    <div class="p-6 space-y-5">

                        {{-- KATEGORI --}}
                        <div>
                            <label for="expense_category_id"
                                   class="block text-sm font-semibold text-[#3B2A23] mb-2">
                                Kategori Pengeluaran <span class="text-red-500">*</span>
                            </label>

                            <select name="expense_category_id"
                                    id="expense_category_id"
                                    required
                                    class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">

                                <option value="">Pilih Kategori</option>

                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('expense_category_id', $expense->expense_category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                        @if(!$category->is_active)
                                            (Tidak Aktif)
                                        @endif
                                    </option>
                                @endforeach

                            </select>

                            @error('expense_category_id')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- TANGGAL DAN NOMINAL --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label for="expense_date"
                                       class="block text-sm font-semibold text-[#3B2A23] mb-2">
                                    Tanggal Pengeluaran <span class="text-red-500">*</span>
                                </label>

                                <input type="date"
                                       name="expense_date"
                                       id="expense_date"
                                       value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                                       required
                                       class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">

                                @error('expense_date')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="amount"
                                       class="block text-sm font-semibold text-[#3B2A23] mb-2">
                                    Nominal Pengeluaran (Rp) <span class="text-red-500">*</span>
                                </label>

                                <input type="number"
                                       name="amount"
                                       id="amount"
                                       value="{{ old('amount', (float) $expense->amount) }}"
                                       min="1"
                                       step="1"
                                       required
                                       class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">

                                @error('amount')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- KETERANGAN --}}
                        <div>
                            <label for="description"
                                   class="block text-sm font-semibold text-[#3B2A23] mb-2">
                                Keterangan Pengeluaran <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                   name="description"
                                   id="description"
                                   value="{{ old('description', $expense->description) }}"
                                   maxlength="255"
                                   required
                                   class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">

                            @error('description')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- METODE PEMBAYARAN --}}
                        <div>
                            <label for="payment_method"
                                   class="block text-sm font-semibold text-[#3B2A23] mb-2">
                                Metode Pembayaran <span class="text-red-500">*</span>
                            </label>

                            <select name="payment_method"
                                    id="payment_method"
                                    required
                                    class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">

                                <option value="">Pilih Metode Pembayaran</option>

                                <option value="cash" {{ old('payment_method', $expense->payment_method) == 'cash' ? 'selected' : '' }}>Tunai</option>

                                <option value="transfer" {{ old('payment_method', $expense->payment_method) == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>

                                <option value="qris" {{ old('payment_method', $expense->payment_method) == 'qris' ? 'selected' : '' }}>QRIS</option>

                                <option value="debit" {{ old('payment_method', $expense->payment_method) == 'debit' ? 'selected' : '' }}>Kartu Debit</option>

                                <option value="credit" {{ old('payment_method', $expense->payment_method) == 'credit' ? 'selected' : '' }}>Kartu Kredit</option>

                                <option value="other" {{ old('payment_method', $expense->payment_method) == 'other' ? 'selected' : '' }}>Lainnya</option>

                            </select>

                            @error('payment_method')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- NOMOR REFERENSI --}}
                        <div>
                            <label for="reference_number"
                                   class="block text-sm font-semibold text-[#3B2A23] mb-2">
                                Nomor Referensi
                            </label>

                            <input type="text"
                                   name="reference_number"
                                   id="reference_number"
                                   value="{{ old('reference_number', $expense->reference_number) }}"
                                   maxlength="100"
                                   class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">

                            @error('reference_number')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BUKTI LAMA --}}
                        @if($expense->receipt_path)
                            <div>
                                <label class="block text-sm font-semibold text-[#3B2A23] mb-2">
                                    Bukti Pengeluaran Saat Ini
                                </label>

                                <a href="{{ asset('storage/' . $expense->receipt_path) }}"
                                   target="_blank"
                                   class="inline-block">
                                    <img src="{{ asset('storage/' . $expense->receipt_path) }}"
                                         alt="Bukti pengeluaran saat ini"
                                         class="w-48 rounded-xl border border-[#E8DCCB]">
                                </a>

                                <p class="text-xs text-[#8B7768] mt-2">
                                    Biarkan kosong jika tidak ingin mengganti bukti.
                                </p>
                            </div>
                        @endif

                        {{-- UPLOAD BUKTI --}}
                        <div>
                            <label for="receipt"
                                   class="block text-sm font-semibold text-[#3B2A23] mb-2">
                                {{ $expense->receipt_path ? 'Ganti Bukti Pengeluaran' : 'Upload Bukti Pengeluaran' }}
                            </label>

                            <input type="file"
                                   name="receipt"
                                   id="receipt"
                                   accept=".jpg,.jpeg,.png,.webp"
                                   class="w-full rounded-xl border border-[#D6C3AD] text-sm file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-[#F3EDE5] file:text-[#3B2A23] file:font-semibold">

                            <p class="text-xs text-[#8B7768] mt-2">
                                JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                            </p>

                            @error('receipt')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- CATATAN --}}
                        <div>
                            <label for="notes"
                                   class="block text-sm font-semibold text-[#3B2A23] mb-2">
                                Catatan Tambahan
                            </label>

                            <textarea name="notes"
                                      id="notes"
                                      rows="4"
                                      class="w-full rounded-xl border-[#D6C3AD] focus:border-[#A88769] focus:ring-[#A88769] text-sm">{{ old('notes', $expense->notes) }}</textarea>

                            @error('notes')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- FOOTER --}}
                    <div class="px-6 py-5 bg-[#FCFAF7] border-t border-[#E8DCCB] flex flex-col sm:flex-row justify-end gap-3">

                        <a href="{{ route('expenses.show', $expense) }}"
                           class="px-5 py-3 rounded-xl border border-[#D6C3AD] text-[#6E5A4F] text-sm font-semibold text-center hover:bg-[#F3EDE5] transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-6 py-3 rounded-xl bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#513B30] transition">
                            Simpan Perubahan
                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>
</x-app-layout>
