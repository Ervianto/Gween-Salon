<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use App\Models\Employee;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PosController extends Controller
{
    /**
     * Halaman utama Point of Sale.
     */
    public function index()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->whereIn('product_type', ['retail', 'both'])
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        $services = Service::with([
            'category',
            'prices',
        ])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $employees = Employee::with('user')
            ->where('status', 'active')
            ->whereIn('position', ['Stylist', 'Therapist'])
            ->orderBy('id')
            ->get();

        $customers = Customer::orderBy('name')->get();

        // Booking yang belum pernah dibuatkan transaksi POS.
        $bookings = Booking::with('customer')
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->whereNotIn(
                'id',
                Transaction::whereNotNull('booking_id')
                    ->select('booking_id')
            )
            ->orderByDesc('booking_date')
            ->orderByDesc('start_time')
            ->get();

        return view('pos.index', compact(
            'products',
            'services',
            'employees',
            'customers',
            'bookings'
        ));
    }

    /**
     * Mengambil detail booking untuk dimasukkan ke POS.
     */
    public function bookingDetails(Booking $booking)
    {
        // Booking yang sudah pernah diproses tidak boleh digunakan lagi.
        $alreadyProcessed = Transaction::where(
            'booking_id',
            $booking->id
        )->exists();

        if ($alreadyProcessed) {
            return response()->json([
                'message' => 'Booking ini sudah memiliki transaksi POS.',
            ], 422);
        }

        if (in_array($booking->status, ['cancelled', 'no_show'])) {
            return response()->json([
                'message' => 'Booking ini tidak dapat diproses.',
            ], 422);
        }

        $booking->load([
            'customer',
            'payments',
            'items.employees.employee.user',
        ]);

        // DP diambil dari pembayaran booking yang benar-benar tercatat.
        $dpPaid = (float) $booking->payments->sum('amount');

        $items = $booking->items->map(function ($item) {
            return [
                'booking_item_id' => $item->id,
                'service_id' => $item->service_id,
                'service_price_id' => $item->service_price_id,
                'name' => $item->service_name,
                'quantity' => (int) $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'price_tier' => $item->price_tier,
                'hair_length' => $item->hair_length,
                'duration_minutes' => $item->duration_minutes,

                'employees' => $item->employees->map(function ($assignment) {
                    $employee = $assignment->employee;

                    return [
                        'id' => $employee->id,
                        'name' => $employee->user->name
                            ?? $employee->name
                            ?? 'Stylist',
                    ];
                })->values(),
            ];
        })->values();

        return response()->json([
            'booking' => [
                'id' => $booking->id,
                'booking_code' => $booking->booking_code,
                'customer_id' => $booking->customer_id,
                'customer_name' => $booking->customer->name
                    ?? $booking->customer_name
                    ?? '',
                'customer_phone' => $booking->customer->phone
                    ?? $booking->customer_phone
                    ?? '',
                'subtotal' => (float) $booking->subtotal,
                'discount_amount' => (float) $booking->discount_amount,
                'total_amount' => (float) $booking->total_amount,
                'dp_paid' => $dpPaid,
                'remaining_amount' => max(
                    0,
                    (float) $booking->total_amount - $dpPaid
                ),
                'items' => $items,
            ],
        ]);
    }


    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:30'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.type' => ['required', 'in:product,service'],
            'items.*.id' => ['required', 'integer'],
            'items.*.priceId' => ['nullable', 'integer'],
            'items.*.bookingItemId' => ['nullable', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:9999'],
            'items.*.employees' => ['nullable', 'array'],
            'items.*.employees.*' => ['integer', 'exists:employees,id'],

            'payment_method' => [
                'required',
                'in:cash,transfer,qris,debit,credit',
            ],

            'cash_received' => ['nullable', 'numeric', 'min:0'],
            'manual_discount' => ['nullable', 'numeric', 'min:0'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Validasi agar stylist tidak dipilih dua kali pada layanan yang sama.
        // Stylist yang sama tetap boleh menangani layanan berbeda.
        foreach ($validated['items'] as $index => $item) {
            $employees = $item['employees'] ?? [];

            if (count($employees) !== count(array_unique($employees))) {
                throw ValidationException::withMessages([
                    "items.$index.employees" =>
                        'Stylist atau terapis tidak boleh dipilih lebih dari satu kali pada layanan yang sama.',
                ]);
            }
        }

        $transaction = DB::transaction(function () use ($validated) {

            $booking = null;
            $bookingDp = 0;
            $discountAmount = 0;

            /*
            |--------------------------------------------------------------------------
            | 1. Validasi Booking dan DP
            |--------------------------------------------------------------------------
            */

            if (!empty($validated['booking_id'])) {

                $booking = DB::table('bookings')
                    ->where('id', $validated['booking_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$booking) {
                    throw ValidationException::withMessages([
                        'booking_id' => 'Booking tidak ditemukan.',
                    ]);
                }

                if (in_array($booking->status, ['cancelled', 'no_show'])) {
                    throw ValidationException::withMessages([
                        'booking_id' => 'Booking tidak dapat diproses.',
                    ]);
                }

                $alreadyProcessed = DB::table('transactions')
                    ->where('booking_id', $booking->id)
                    ->exists();

                if ($alreadyProcessed) {
                    throw ValidationException::withMessages([
                        'booking_id' => 'Booking ini sudah memiliki transaksi POS.',
                    ]);
                }

                $bookingDp = (float) DB::table('booking_payments')
                    ->where('booking_id', $booking->id)
                    ->sum('amount');

                $discountAmount = (float) $booking->discount_amount;

                if ((float) ($validated['manual_discount'] ?? 0) > 0) {
                    throw ValidationException::withMessages([
                        'manual_discount' => 'Diskon tambahan tidak diperbolehkan untuk transaksi Booking.',
                    ]);
                }

            } else {
                $discountAmount = (float) ($validated['manual_discount'] ?? 0);
            }

            /*
            |--------------------------------------------------------------------------
            | 2. Ambil Item Booking
            |--------------------------------------------------------------------------
            */

            $bookingItems = collect();

            if ($booking) {
                $bookingItems = DB::table('booking_items')
                    ->where('booking_id', $booking->id)
                    ->get()
                    ->keyBy('id');

                $submittedBookingItemIds = collect($validated['items'])
                    ->pluck('bookingItemId')
                    ->filter()
                    ->map(fn ($id) => (int) $id)
                    ->values();

                if (
                    $submittedBookingItemIds->count() !==
                    $submittedBookingItemIds->unique()->count()
                ) {
                    throw ValidationException::withMessages([
                        'items' => 'Item Booking tidak boleh dimasukkan lebih dari satu kali.',
                    ]);
                }

                if (
                    $submittedBookingItemIds->sort()->values()->all() !==
                    $bookingItems->keys()->map(fn ($id) => (int) $id)
                        ->sort()->values()->all()
                ) {
                    throw ValidationException::withMessages([
                        'items' => 'Daftar layanan Booking tidak sesuai dengan data aslinya.',
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Validasi Harga dan Siapkan Item Transaksi
            |--------------------------------------------------------------------------
            */

            $preparedItems = [];
            $subtotal = 0;

            foreach ($validated['items'] as $row) {

                $quantity = (int) $row['quantity'];
                $type = $row['type'];

                $itemName = '';
                $unitPrice = 0;
                $serviceId = null;
                $servicePriceId = null;
                $productId = null;
                $priceTier = null;
                $hairLength = null;
                $duration = null;
                $unit = null;
                $commissionRate = null;
                $unitCost = 0;

                /*
                |--------------------------------------------------------------------------
                | PRODUK
                |--------------------------------------------------------------------------
                */

                if ($type === 'product') {

                    $product = DB::table('products')
                        ->where('id', $row['id'])
                        ->where('is_active', true)
                        ->whereIn('product_type', ['retail', 'both'])
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'items' => 'Produk tidak ditemukan atau tidak dapat dijual.',
                        ]);
                    }

                    $itemName = $product->name;
                    $unitPrice = (float) $product->selling_price;
                    $productId = $product->id;
                    $unit = $product->unit;
                    $unitCost = (float) $product->purchase_price;

                    if ($quantity > (float) $product->stock_quantity) {
                        throw ValidationException::withMessages([
                            'items' => 'Stok ' . $product->name .
                                ' tidak mencukupi. Stok tersedia: ' .
                                number_format((float) $product->stock_quantity, 3, ',', '.'),
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | LAYANAN DARI BOOKING
                |--------------------------------------------------------------------------
                */

                if (
                    $type === 'service' &&
                    !empty($row['bookingItemId'])
                ) {

                    if (!$booking) {
                        throw ValidationException::withMessages([
                            'items' => 'Item Booking tidak valid.',
                        ]);
                    }

                    $bookingItem = $bookingItems->get(
                        (int) $row['bookingItemId']
                    );

                    if (!$bookingItem) {
                        throw ValidationException::withMessages([
                            'items' => 'Layanan Booking tidak ditemukan.',
                        ]);
                    }

                    $itemName = $bookingItem->service_name;
                    $unitPrice = (float) $bookingItem->unit_price;
                    $serviceId = $bookingItem->service_id;
                    $servicePriceId = $bookingItem->service_price_id;
                    $priceTier = $bookingItem->price_tier;
                    $hairLength = $bookingItem->hair_length;
                    $duration = $bookingItem->duration_minutes;
                }

                /*
                |--------------------------------------------------------------------------
                | LAYANAN TAMBAHAN DARI KATALOG POS
                |--------------------------------------------------------------------------
                */

                elseif ($type === 'service') {

                $service = DB::table('services')
                    ->where('id', $row['id'])
                    ->where('is_active', true)
                    ->first();

                if (!$service || empty($row['priceId'])) {
                    throw ValidationException::withMessages([
                        'items' => 'Layanan atau variasi harga tidak valid.',
                    ]);
                }

                $price = DB::table('service_prices')
                    ->where('id', $row['priceId'])
                    ->where('service_id', $service->id)
                    ->first();

                if (!$price) {
                    throw ValidationException::withMessages([
                        'items' => 'Variasi harga layanan tidak ditemukan.',
                    ]);
                }

                // Pastikan tingkatan harga valid.
                if (!in_array($price->price_tier, ['owner', 'stylist'])) {
                    throw ValidationException::withMessages([
                        'items' => 'Tingkatan harga layanan tidak valid.',
                    ]);
                }

                // Validasi variasi berdasarkan model harga layanan.
                if ($service->pricing_type === 'custom') {

                    if ($price->hair_length !== 'none') {
                        throw ValidationException::withMessages([
                            'items' => 'Layanan Custom hanya menggunakan harga tanpa panjang rambut.',
                        ]);
                    }

                } elseif ($service->pricing_type === 'hair_length') {

                    if (!in_array($price->hair_length, ['short', 'medium', 'long'])) {
                        throw ValidationException::withMessages([
                            'items' => 'Layanan Hair Length harus menggunakan variasi panjang rambut.',
                        ]);
                    }

                } else {

                    throw ValidationException::withMessages([
                        'items' => 'Model harga layanan tidak valid.',
                    ]);
                }

                $itemName = $service->name;
                $unitPrice = (float) $price->price;
                $serviceId = $service->id;
                $servicePriceId = $price->id;
                $priceTier = $price->price_tier;
                $hairLength = $price->hair_length;
                $duration = $service->duration_minutes;
            }

                /*
                |--------------------------------------------------------------------------
                | Ambil Konfigurasi Komisi Layanan
                |--------------------------------------------------------------------------
                */

                if ($type === 'service') {

                    $serviceCommission = DB::table('services')
                        ->where('id', $serviceId)
                        ->first();

                    if (!$serviceCommission) {
                        throw ValidationException::withMessages([
                            'items' => 'Data layanan tidak ditemukan untuk perhitungan komisi.',
                        ]);
                    }

                    $commissionRate = (float) $serviceCommission->commission_value;

                    if (
                        $serviceCommission->commission_type !== 'percentage' ||
                        $commissionRate < 5 ||
                        $commissionRate > 20
                    ) {
                        throw ValidationException::withMessages([
                            'items' => 'Persentase komisi layanan ' . $itemName .
                                ' harus menggunakan tipe percentage dengan nilai 5% sampai 20%.',
                        ]);
                    }
                }

                if ($unitPrice < 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Harga item tidak valid.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | 4. Validasi Stylist
                |--------------------------------------------------------------------------
                */

                $employeeIds = [];

                if ($type === 'service') {

                    $employeeIds = collect($row['employees'] ?? [])
                        ->map(fn ($id) => (int) $id)
                        ->unique()
                        ->values()
                        ->all();

                    if (count($employeeIds) === 0) {
                        throw ValidationException::withMessages([
                            'items' => 'Setiap layanan wajib memiliki minimal satu stylist.',
                        ]);
                    }

                    $validEmployees = DB::table('employees')
                        ->whereIn('id', $employeeIds)
                        ->where('status', 'active')
                        ->whereIn('position', ['Stylist', 'Therapist'])
                        ->count();

                    if ($validEmployees !== count($employeeIds)) {
                        throw ValidationException::withMessages([
                            'items' => 'Terdapat stylist yang tidak aktif atau tidak valid.',
                        ]);
                    }
                }

                $itemSubtotal = round($unitPrice * $quantity, 2);

                $subtotal += $itemSubtotal;

                $preparedItems[] = [
                    'type' => $type,
                    'name' => $itemName,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'unit_cost' => $unitCost,
                    'subtotal' => $itemSubtotal,
                    'service_id' => $serviceId,
                    'service_price_id' => $servicePriceId,
                    'product_id' => $productId,
                    'commission_rate' => $commissionRate,
                    'discount_allocated' => 0,
                    'price_tier' => $priceTier,
                    'hair_length' => $hairLength,
                    'duration_minutes' => $duration,
                    'unit' => $unit,
                    'employees' => $employeeIds,
                ];
            }

            $subtotal = round($subtotal, 2);
            $discountAmount = round($discountAmount, 2);

            if ($discountAmount > $subtotal) {
                throw ValidationException::withMessages([
                    'manual_discount' => 'Diskon tidak boleh melebihi subtotal transaksi.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Alokasi Diskon ke Setiap Item
            |--------------------------------------------------------------------------
            | Diskon dibagikan secara proporsional berdasarkan subtotal item.
            | Perhitungan menggunakan satuan sen agar tidak terjadi selisih
            | pembulatan. Sisa pembulatan dialokasikan ke item terakhir.
            */

            $subtotalCents = (int) round($subtotal * 100);
            $discountCents = (int) round($discountAmount * 100);
            $allocatedDiscountCents = 0;

            $lastItemIndex = count($preparedItems) - 1;

            foreach ($preparedItems as $index => &$item) {

                $itemSubtotalCents = (int) round($item['subtotal'] * 100);

                if ($index === $lastItemIndex) {

                    $itemDiscountCents = $discountCents - $allocatedDiscountCents;

                } else {

                    $itemDiscountCents = $subtotalCents > 0
                        ? intdiv(
                            $discountCents * $itemSubtotalCents,
                            $subtotalCents
                        )
                        : 0;
                }

                $item['discount_allocated'] = $itemDiscountCents / 100;

                $allocatedDiscountCents += $itemDiscountCents;
            }

            unset($item);

            $totalAmount = round($subtotal - $discountAmount, 2);

            if ($bookingDp > $totalAmount) {
                throw ValidationException::withMessages([
                    'booking_id' => 'DP Booking lebih besar daripada total setelah diskon. Periksa kembali nilai DP dan diskon.',
                ]);
            }

            $paymentAmount = round($totalAmount - $bookingDp, 2);

            /*
            |--------------------------------------------------------------------------
            | 5. Validasi Pembayaran
            |--------------------------------------------------------------------------
            */

            if ($validated['payment_method'] === 'cash') {

                $cashReceived = (float) ($validated['cash_received'] ?? 0);

                if ($cashReceived < $paymentAmount) {
                    throw ValidationException::withMessages([
                        'cash_received' => 'Uang yang diterima belum mencukupi total pembayaran.',
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Tentukan Identitas Pelanggan
            |--------------------------------------------------------------------------
            */

            $customerId = $booking
                ? $booking->customer_id
                : ($validated['customer_id'] ?? null);

            $customerName = null;
            $customerPhone = null;

            // Jika pelanggan terdaftar, ambil identitas dari database.
            if ($customerId) {

                $customer = DB::table('customers')
                    ->where('id', $customerId)
                    ->first();

                if (!$customer) {
                    throw ValidationException::withMessages([
                        'customer_id' => 'Data pelanggan tidak ditemukan.',
                    ]);
                }

                $customerName = $customer->name;
                $customerPhone = $customer->phone;

            // Jika bukan transaksi booking dan pelanggan tidak terdaftar,
            // gunakan identitas walk-in yang dikirim dari POS.
            } elseif (!$booking) {

                $customerName = $validated['customer_name'] ?? null;
                $customerPhone = $validated['customer_phone'] ?? null;
            }

            /*
            |--------------------------------------------------------------------------
            | 6. Buat Transaksi
            |--------------------------------------------------------------------------
            */

            $transactionNumber = 'TRX-' .
                now()->format('Ymd-His') . '-' .
                Str::upper(Str::random(5));

            $transactionId = DB::table('transactions')->insertGetId([
                'transaction_number' => $transactionNumber,
                'booking_id' => $booking?->id,
                'customer_id' => $customerId,
                'customer_name' => $customerName,
                'customer_phone' => $customerPhone,
                'transaction_date' => now(),
                'status' => 'paid',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'booking_dp_amount' => $bookingDp,
                'notes' => $validated['notes'] ?? null,
                'paid_at' => now(),
                'created_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | 7. Simpan Item dan Penugasan Stylist
            |--------------------------------------------------------------------------
            */

            foreach ($preparedItems as $item) {

                $transactionItemId = DB::table('transaction_items')
                    ->insertGetId([
                        'transaction_id' => $transactionId,
                        'item_type' => $item['type'],
                        'service_id' => $item['service_id'],
                        'service_price_id' => $item['service_price_id'],
                        'product_id' => $item['product_id'],
                        'item_name' => $item['name'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'unit_cost' => $item['unit_cost'],
                        'discount_amount' => $item['discount_allocated'],
                        'subtotal' => $item['subtotal'],
                        'price_tier' => $item['price_tier'],
                        'hair_length' => $item['hair_length'],
                        'duration_minutes' => $item['duration_minutes'],
                        'unit' => $item['unit'],
                        'notes' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                foreach ($item['employees'] as $index => $employeeId) {

                    DB::table('transaction_item_employees')
                        ->insert([
                            'transaction_item_id' => $transactionItemId,
                            'employee_id' => $employeeId,
                            'sort_order' => $index + 1,
                            'notes' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Simpan Komisi Stylist / Therapist
                |--------------------------------------------------------------------------
                | Komisi hanya berlaku untuk layanan.
                | Dasar perhitungan adalah subtotal layanan setelah diskon.
                */

                if (
                    $item['type'] === 'service' &&
                    count($item['employees']) > 0
                ) {

                    $commissionBase = round(
                        $item['subtotal'] - $item['discount_allocated'],
                        2
                    );

                    $commissionRate = (float) $item['commission_rate'];

                    // Hitung total komisi layanan dalam satuan sen.
                    $totalCommissionCents = (int) round(
                        $commissionBase * $commissionRate / 100 * 100
                    );

                    // Komisi nol tidak perlu menghasilkan catatan pembayaran.
                    if ($totalCommissionCents > 0) {

                        $employeeCount = count($item['employees']);

                        // Bagi rata komisi kepada seluruh stylist/therapist.
                        $commissionPerEmployee = intdiv(
                            $totalCommissionCents,
                            $employeeCount
                        );

                        // Sisa pembulatan dibagikan kepada stylist urutan pertama.
                        $remainingCommission = $totalCommissionCents % $employeeCount;

                        foreach ($item['employees'] as $index => $employeeId) {

                            $employeeCommissionCents = $commissionPerEmployee;

                            if ($index < $remainingCommission) {
                                $employeeCommissionCents++;
                            }

                            DB::table('stylist_commissions')->insert([
                                'transaction_id' => $transactionId,
                                'transaction_item_id' => $transactionItemId,
                                'employee_id' => $employeeId,
                                'commission_rate' => $commissionRate,
                                'commission_base' => $commissionBase,
                                'commission_amount' => $employeeCommissionCents / 100,
                                'status' => 'unpaid',
                                'paid_at' => null,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | 8. Kurangi Stok Produk dan Catat Stock Movement
                |--------------------------------------------------------------------------
                */

                if ($item['type'] === 'product') {

                    $product = DB::table('products')
                        ->where('id', $item['product_id'])
                        ->lockForUpdate()
                        ->first();

                    $stockBefore = (float) $product->stock_quantity;
                    $quantity = (float) $item['quantity'];

                    if ($quantity > $stockBefore) {
                        throw ValidationException::withMessages([
                            'items' => 'Stok produk berubah dan tidak lagi mencukupi.',
                        ]);
                    }

                    $stockAfter = $stockBefore - $quantity;

                    DB::table('products')
                        ->where('id', $product->id)
                        ->update([
                            'stock_quantity' => $stockAfter,
                            'updated_at' => now(),
                        ]);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'type' => 'out',
                        'quantity' => $quantity,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'unit_cost' => $product->purchase_price,
                        'reference_number' => $transactionNumber,
                        'notes' => 'Penjualan POS ' . $transactionNumber,
                        'created_by' => auth()->id(),
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 9. Simpan Satu Pembayaran
            |--------------------------------------------------------------------------
            */

            $paymentNotes = $validated['notes'] ?? null;

            if ($validated['payment_method'] === 'cash') {

                $cashReceived = (float) ($validated['cash_received'] ?? 0);
                $change = round($cashReceived - $paymentAmount, 2);

                $paymentNotes = trim(
                    ($paymentNotes ? $paymentNotes . ' | ' : '') .
                    'Uang diterima: ' . $cashReceived .
                    '; Kembalian: ' . $change
                );
            }

            DB::table('transaction_payments')->insert([
                'transaction_id' => $transactionId,
                'amount' => $paymentAmount,
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $paymentNotes,
                'paid_at' => now(),
                'received_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | 10. Tandai Booking Selesai
            |--------------------------------------------------------------------------
            */

            if ($booking) {

                DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update([
                        'status' => 'completed',
                        'completed_at' => now(),
                        'updated_at' => now(),
                    ]);
            }

            return [
                'id' => $transactionId,
                'transaction_number' => $transactionNumber,
                'total_amount' => $totalAmount,
                'booking_dp_amount' => $bookingDp,
                'payment_amount' => $paymentAmount,
            ];
        }, 3);

        return response()->json([
            'message' => 'Transaksi berhasil disimpan.',
            'transaction' => $transaction,
        ], 201);
    }

}
