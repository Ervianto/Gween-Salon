<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan.
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        // Pencarian pelanggan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('customer_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter status pelanggan
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $customers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik pelanggan
        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('is_active', true)->count();
        $inactiveCustomers = Customer::where('is_active', false)->count();

        return view('customers.index', compact(
            'customers',
            'totalCustomers',
            'activeCustomers',
            'inactiveCustomers'
        ));
    }

    /**
     * Form tambah pelanggan.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Menyimpan pelanggan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'unique:customers,phone',
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
                'unique:customers,email',
            ],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ]);

        DB::transaction(function () use ($validated) {

            // Membuat kode pelanggan sementara
            $customer = Customer::create([
                ...$validated,
                'customer_code' => 'TEMP-' . uniqid(),
                'is_active' => true,
            ]);

            // Membuat kode pelanggan berdasarkan ID
            $customer->update([
                'customer_code' => 'GW-C' . str_pad(
                    $customer->id,
                    5,
                    '0',
                    STR_PAD_LEFT
                ),
            ]);
        });

        return redirect()
            ->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pelanggan.
     */
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * Form edit pelanggan.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Memperbarui data pelanggan.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('customers', 'phone')->ignore($customer->id),
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('customers', 'email')->ignore($customer->id),
            ],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'phone.unique' => 'Nomor HP sudah digunakan pelanggan lain.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan pelanggan lain.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus pelanggan.
     */
    public function destroy(Customer $customer)
    {
        // Pengamanan untuk riwayat transaksi di masa mendatang.
        if (
            method_exists($customer, 'transactions') &&
            $customer->transactions()->exists()
        ) {
            return back()->with(
                'error',
                'Pelanggan memiliki riwayat transaksi sehingga tidak dapat dihapus. Nonaktifkan pelanggan sebagai gantinya.'
            );
        }

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    /**
     * Mengaktifkan atau menonaktifkan pelanggan.
     */
    public function toggleStatus(Customer $customer)
    {
        $customer->update([
            'is_active' => !$customer->is_active,
        ]);

        return back()->with(
            'success',
            $customer->is_active
                ? 'Pelanggan berhasil diaktifkan.'
                : 'Pelanggan berhasil dinonaktifkan.'
        );
    }
}
