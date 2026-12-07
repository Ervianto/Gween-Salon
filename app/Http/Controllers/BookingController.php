<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingPayment;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use App\Models\ServicePrice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar booking dan antrean.
     */
    public function index(Request $request)
    {
        $query = Booking::with([
            'customer',
            'items.service',
            'items.employees.employee.user',
            'payments',
            'creator',
        ])->latest('booking_date')->latest();

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('booking_type')) {
            $query->where('booking_type', $request->booking_type);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->paginate(15)->withQueryString();

        $today = now()->toDateString();

        $statistics = [
            'total' => Booking::whereDate('booking_date', $today)->count(),

            'upcoming' => Booking::whereDate('booking_date', $today)
                ->where('status', 'upcoming')
                ->count(),

            'in_progress' => Booking::whereDate('booking_date', $today)
                ->where('status', 'in_progress')
                ->count(),

            'completed' => Booking::whereDate('booking_date', $today)
                ->where('status', 'completed')
                ->count(),
        ];

        return view('bookings.index', compact(
            'bookings',
            'statistics'
        ));
    }

    /**
     * Form tambah booking.
     */
    public function create(Request $request)
    {
        $customers = Customer::where('is_active', true)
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
            ->orderBy('employee_code')
            ->get();

        $bookingDate = $request->query(
            'date',
            now()->format('Y-m-d')
        );

        return view('bookings.create', compact(
            'customers',
            'services',
            'employees',
            'bookingDate'
        ));
    }

    /**
     * Menyimpan booking atau Walk-In.
     */
    public function store(Request $request)
    {
        $booking = $this->saveBooking($request);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Booking berhasil dibuat.');
    }

    /**
     * Menampilkan detail booking.
     */
    public function show(Booking $booking)
    {
        $booking->load([
            'customer',
            'creator',
            'items.service.category',
            'items.servicePrice',
            'items.employees.employee.user',
            'payments.receiver',
        ]);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Form edit booking.
     */
    public function edit(Booking $booking)
    {
        if ($booking->status !== 'upcoming') {
            return redirect()
                ->route('bookings.show', $booking)
                ->with('error', 'Hanya booking yang masih menunggu yang dapat diedit.');
        }

        if ($booking->payments()->exists()) {
            return redirect()
                ->route('bookings.show', $booking)
                ->with('error', 'Booking yang sudah memiliki pembayaran tidak dapat diedit.');
        }

        $customers = Customer::where('is_active', true)
            ->orderBy('name')
            ->get();

        $services = Service::with(['category', 'prices'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $employees = Employee::with('user')
            ->where('status', 'active')
            ->orderBy('employee_code')
            ->get();

        $booking->load([
            'items.service',
            'items.servicePrice',
            'items.employees',
        ]);

        return view('bookings.edit', compact(
            'booking',
            'customers',
            'services',
            'employees'
        ));
    }

    /**
     * Memperbarui booking.
     */
    public function update(Request $request, Booking $booking)
    {
        if ($booking->status !== 'upcoming') {
            return back()->with('error', 'Booking ini tidak dapat diedit.');
        }

        if ($booking->payments()->exists()) {
            return back()->with(
                'error',
                'Booking yang sudah memiliki pembayaran tidak dapat diedit.'
            );
        }

        $this->saveBooking($request, $booking);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Booking berhasil diperbarui.');
    }

    /**
     * Membatalkan booking.
     */
    public function destroy(Booking $booking)
    {
        if (!in_array($booking->status, ['upcoming'])) {
            return back()->with(
                'error',
                'Hanya booking yang masih menunggu yang dapat dibatalkan.'
            );
        }

        $booking->update([
            'status' => 'cancelled',
            'cancellation_reason' => 'Dibatalkan oleh petugas.',
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dibatalkan.');
    }

    /**
     * Mengubah status antrean.
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:in_progress,completed,cancelled,no_show',
            ],
        ]);

        $newStatus = $validated['status'];

        $allowedTransitions = [
            'upcoming' => ['in_progress', 'cancelled', 'no_show'],
            'in_progress' => ['completed'],
        ];

        if (
            !isset($allowedTransitions[$booking->status]) ||
            !in_array($newStatus, $allowedTransitions[$booking->status])
        ) {
            return back()->with(
                'error',
                'Perubahan status antrean tidak diperbolehkan.'
            );
        }

        $updates = ['status' => $newStatus];

        if ($newStatus === 'in_progress') {
            $updates['arrived_at'] = $booking->arrived_at ?? now();
            $updates['started_at'] = now();
        }

        if ($newStatus === 'completed') {
            $updates['completed_at'] = now();
        }

        if ($newStatus === 'cancelled') {
            $updates['cancellation_reason'] = 'Dibatalkan oleh petugas.';
        }

        $booking->update($updates);

        return back()->with(
            'success',
            'Status antrean berhasil diperbarui.'
        );
    }

    /**
     * Mencatat satu kali pembayaran DP untuk booking.
     */
    public function storePayment(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'payment_method' => [
                'required',
                'in:cash,transfer,qris,debit,credit',
            ],

            'reference_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($booking, $validated) {

            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($lockedBooking->status, ['cancelled', 'no_show'])) {
                throw ValidationException::withMessages([
                    'amount' => 'Booking yang dibatalkan atau tidak hadir tidak dapat menerima pembayaran.',
                ]);
            }

            if ($lockedBooking->payments()->exists()) {
                throw ValidationException::withMessages([
                    'amount' => 'DP untuk booking ini sudah pernah dibayarkan. Pembayaran berikutnya dilakukan melalui POS saat checkout.',
                ]);
            }

            $amount = (float) $validated['amount'];
            $totalAmount = (float) $lockedBooking->total_amount;

            if ($amount > $totalAmount) {
                throw ValidationException::withMessages([
                    'amount' => 'Jumlah DP tidak boleh melebihi total tagihan booking.',
                ]);
            }

            BookingPayment::create([
                'booking_id' => $lockedBooking->id,
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'paid_at' => now(),
                'received_by' => auth()->id(),
            ]);

            $lockedBooking->update([
                'deposit_amount' => $amount,
            ]);
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'DP berhasil dicatat.');
    }

    /**
     * Menyimpan data booking.
     * Digunakan untuk store dan update.
     */
    private function saveBooking(
        Request $request,
        ?Booking $booking = null
    ): Booking {
        $validated = $request->validate([
            'booking_type' => [
                'required',
                'in:booking,walk_in',
            ],

            'customer_id' => [
                'nullable',
                'exists:customers,id',
            ],

            'customer_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'customer_phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'booking_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.service_id' => [
                'required',
                'integer',
                'exists:services,id',
            ],

            'items.*.service_price_id' => [
                'required',
                'integer',
                'exists:service_prices,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],

            'items.*.employee_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.employee_ids.*' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'items.*.notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        // Cegah stylist yang sama dipilih dua kali pada satu layanan.
        foreach ($validated['items'] as $index => $item) {
            $employeeIds = $item['employee_ids'];

            if (count($employeeIds) !== count(array_unique($employeeIds))) {
                throw ValidationException::withMessages([
                    "items.$index.employee_ids" =>
                        'Stylist yang sama tidak boleh dipilih dua kali dalam satu layanan.',
                ]);
            }
        }

        if ($validated['customer_id'] ?? null) {
            $customer = Customer::where('is_active', true)
                ->find($validated['customer_id']);

            if (!$customer) {
                throw ValidationException::withMessages([
                    'customer_id' => 'Pelanggan tidak ditemukan atau sudah tidak aktif.',
                ]);
            }
        }

        $preparedItems = $this->prepareItems($validated['items']);

        $this->assertStylistAvailability(
            $validated['booking_date'],
            $validated['start_time'],
            $preparedItems,
            $booking?->id
        );

        return DB::transaction(function () use (
            $validated,
            $preparedItems,
            $booking
        ) {

            Booking::whereDate('booking_date', $validated['booking_date'])
                ->lockForUpdate()
                ->get(['id']);

            $sameDate = $booking &&
                $booking->booking_date->toDateString() === $validated['booking_date'];

            $queueNumber = $sameDate
                ? $booking->queue_number
                : (
                    (int) Booking::whereDate('booking_date', $validated['booking_date'])
                        ->max('queue_number') + 1
                );

            $start = Carbon::parse(
                $validated['booking_date'] . ' ' . $validated['start_time']
            );

            $totalDuration = collect($preparedItems)->sum(
                fn ($item) => $item['duration_minutes'] * $item['quantity']
            );

            $end = $start->copy()->addMinutes($totalDuration);

            $subtotal = collect($preparedItems)->sum(
                fn ($item) => $item['subtotal']
            );

            $customer = !empty($validated['customer_id'])
                ? Customer::find($validated['customer_id'])
                : null;

            $bookingData = [
                'queue_number' => $queueNumber,
                'booking_type' => $validated['booking_type'],
                'customer_id' => $customer?->id,
                'customer_name' => $customer?->name
                    ?? ($validated['customer_name'] ?? null),
                'customer_phone' => $customer?->phone
                    ?? ($validated['customer_phone'] ?? null),
                'booking_date' => $validated['booking_date'],
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'total_amount' => $subtotal,
                'notes' => $validated['notes'] ?? null,
            ];

            if ($booking) {
                $booking->update($bookingData);
                $booking->items()->delete();
            } else {
                $bookingData['booking_code'] =
                    'GW-B' .
                    Carbon::parse($validated['booking_date'])->format('Ymd') .
                    '-' .
                    str_pad($queueNumber, 4, '0', STR_PAD_LEFT);

                $bookingData['status'] = 'upcoming';
                $bookingData['deposit_amount'] = 0;
                $bookingData['created_by'] = auth()->id();

                $booking = Booking::create($bookingData);
            }

            foreach ($preparedItems as $itemData) {
                $employeeIds = $itemData['employee_ids'];

                unset($itemData['employee_ids']);

                $bookingItem = $booking->items()->create($itemData);

                foreach ($employeeIds as $index => $employeeId) {
                    $bookingItem->employees()->create([
                        'employee_id' => $employeeId,
                        'sort_order' => $index + 1,
                    ]);
                }
            }

            return $booking;
        });
    }

    /**
     * Memeriksa layanan, harga, dan stylist yang dipilih.
     */
    private function prepareItems(array $items): array
    {
        $prepared = [];

        foreach ($items as $index => $item) {

            $service = Service::where('is_active', true)
                ->find($item['service_id']);

            if (!$service) {
                throw ValidationException::withMessages([
                    "items.{$index}.service_id" =>
                        'Layanan tidak tersedia atau sudah tidak aktif.',
                ]);
            }

            $price = ServicePrice::where('service_id', $service->id)
                ->find($item['service_price_id']);

            if (!$price) {
                throw ValidationException::withMessages([
                    "items.{$index}.service_price_id" =>
                        'Harga layanan tidak sesuai dengan layanan yang dipilih.',
                ]);
            }

            // Validasi model harga layanan.
            if ($service->pricing_type === 'custom') {
                if ($price->hair_length !== 'none') {
                    throw ValidationException::withMessages([
                        "items.{$index}.service_price_id" =>
                            'Layanan Custom hanya boleh menggunakan harga Owner atau Stylist tanpa panjang rambut.',
                    ]);
                }
            } elseif (
                $service->pricing_type === 'hair_length' &&
                !in_array($price->hair_length, ['short', 'medium', 'long'])
            ) {
                throw ValidationException::withMessages([
                    "items.{$index}.service_price_id" =>
                        'Layanan berdasarkan panjang rambut harus menggunakan pilihan Short, Medium, atau Long.',
                ]);
            }

            // Validasi kategori harga.
            if (!in_array($price->price_tier, ['owner', 'stylist'])) {
                throw ValidationException::withMessages([
                    "items.{$index}.service_price_id" =>
                        'Kategori harga layanan tidak valid.',
                ]);
            }

            $employeeIds = array_values(array_unique($item['employee_ids']));

            $activeEmployees = Employee::where('status', 'active')
                ->whereIn('id', $employeeIds)
                ->count();

            if ($activeEmployees !== count($employeeIds)) {
                throw ValidationException::withMessages([
                    "items.{$index}.employee_ids" =>
                        'Salah satu stylist tidak aktif atau tidak ditemukan.',
                ]);
            }

            $quantity = (int) $item['quantity'];
            $unitPrice = (float) $price->price;

            $prepared[] = [
                'service_id' => $service->id,
                'service_price_id' => $price->id,
                'service_name' => $service->name,
                'price_tier' => $price->price_tier,
                'hair_length' => $price->hair_length,
                'duration_minutes' => $service->duration_minutes,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $unitPrice * $quantity,
                'notes' => $item['notes'] ?? null,
                'employee_ids' => $employeeIds,
            ];
        }

        return $prepared;
    }

    /**
     * Memeriksa agar jadwal stylist tidak bertabrakan.
     */
    private function assertStylistAvailability(
        string $date,
        string $startTime,
        array $items,
        ?int $ignoreBookingId = null
    ): void {
        $candidateStart = Carbon::parse($date . ' ' . $startTime);

        $existingBookings = Booking::with([
            'items.employees',
        ])
            ->whereDate('booking_date', $date)
            ->whereIn('status', ['upcoming', 'in_progress'])
            ->when(
                $ignoreBookingId,
                fn ($query) => $query->where('id', '!=', $ignoreBookingId)
            )
            ->get();

        $currentStart = $candidateStart->copy();

        foreach ($items as $item) {

            $duration = $item['duration_minutes'] * $item['quantity'];

            $currentEnd = $currentStart->copy()
                ->addMinutes($duration);

            foreach ($item['employee_ids'] as $employeeId) {

                foreach ($existingBookings as $existingBooking) {

                    if (!$existingBooking->start_time) {
                        continue;
                    }

                    $existingStart = Carbon::parse(
                        $date . ' ' . $existingBooking->start_time
                    );

                    foreach ($existingBooking->items as $existingItem) {

                        $existingDuration =
                            $existingItem->duration_minutes *
                            $existingItem->quantity;

                        $existingEnd = $existingStart->copy()
                            ->addMinutes($existingDuration);

                        $assigned = $existingItem->employees->contains(
                            'employee_id',
                            $employeeId
                        );

                        $overlaps =
                            $currentStart->lt($existingEnd) &&
                            $currentEnd->gt($existingStart);

                        if ($assigned && $overlaps) {

                            $employee = Employee::with('user')
                                ->find($employeeId);

                            $employeeName = $employee?->user?->name
                                ?? $employee?->employee_code
                                ?? 'Stylist';

                            throw ValidationException::withMessages([
                                'items' =>
                                    "Jadwal {$employeeName} bertabrakan dengan booking lain pada tanggal dan jam tersebut.",
                            ]);
                        }

                        $existingStart = $existingEnd;
                    }
                }
            }

            $currentStart = $currentEnd;
        }
    }
}
