<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['category', 'prices'])
            ->latest()
            ->paginate(10);

        return view('services.index', compact('services'));
    }

    public function create()
    {
        $categories = ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('services.create', compact('categories'));
    }

    /**
     * Aturan validasi harga berdasarkan model harga layanan.
     */
    private function priceRules(string $pricingType): array
    {
        if ($pricingType === 'custom') {
            return [
                'prices' => ['required', 'array', 'size:2'],

                'prices.owner.price_tier' => [
                    'required',
                    Rule::in(['owner']),
                ],
                'prices.owner.hair_length' => [
                    'required',
                    Rule::in(['none']),
                ],
                'prices.owner.price' => [
                    'required',
                    'numeric',
                    'min:0',
                ],

                'prices.stylist.price_tier' => [
                    'required',
                    Rule::in(['stylist']),
                ],
                'prices.stylist.hair_length' => [
                    'required',
                    Rule::in(['none']),
                ],
                'prices.stylist.price' => [
                    'required',
                    'numeric',
                    'min:0',
                ],
            ];
        }

        return [
            'prices' => ['required', 'array', 'size:6'],

            'prices.*.price_tier' => [
                'required',
                Rule::in(['owner', 'stylist']),
            ],
            'prices.*.hair_length' => [
                'required',
                Rule::in(['short', 'medium', 'long']),
            ],
            'prices.*.price' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function store(Request $request)
    {
        $pricingType = $request->input('pricing_type', 'hair_length');

        $validated = $request->validate(array_merge([
            'service_category_id' => [
                'required',
                'exists:service_categories,id',
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'pricing_type' => [
                'required',
                Rule::in(['hair_length', 'custom']),
            ],
            'duration_minutes' => [
                'required',
                'integer',
                'min:1',
            ],
            'commission_type' => [
                'required',
                Rule::in(['percentage']),
            ],
            'commission_value' => [
                'required',
                'numeric',
                'min:5',
                'max:20',
            ],
        ], $this->priceRules($pricingType)));

        DB::transaction(function () use ($validated) {
            $service = Service::create([
                'service_category_id' => $validated['service_category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'pricing_type' => $validated['pricing_type'],
                'duration_minutes' => $validated['duration_minutes'],
                'commission_type' => $validated['commission_type'],
                'commission_value' => $validated['commission_value'],
                'is_active' => true,
            ]);

            foreach ($validated['prices'] as $price) {
                $service->prices()->create($price);
            }
        });

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function show(Service $service)
    {
        $service->load(['category', 'prices']);

        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        $categories = ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $service->load('prices');

        return view('services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        $pricingType = $request->input(
            'pricing_type',
            $service->pricing_type
        );

        $validated = $request->validate(array_merge([
            'service_category_id' => [
                'required',
                'exists:service_categories,id',
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'pricing_type' => [
                'required',
                Rule::in(['hair_length', 'custom']),
            ],
            'duration_minutes' => [
                'required',
                'integer',
                'min:1',
            ],
            'commission_type' => [
                'required',
                Rule::in(['percentage']),
            ],
            'commission_value' => [
                'required',
                'numeric',
                'min:5',
                'max:20',
            ],
        ], $this->priceRules($pricingType)));

        DB::transaction(function () use ($validated, $service) {
            $service->update([
                'service_category_id' => $validated['service_category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'pricing_type' => $validated['pricing_type'],
                'duration_minutes' => $validated['duration_minutes'],
                'commission_type' => $validated['commission_type'],
                'commission_value' => $validated['commission_value'],
            ]);

            // Ganti seluruh daftar harga dengan data terbaru.
            $service->prices()->delete();

            foreach ($validated['prices'] as $price) {
                $service->prices()->create($price);
            }
        });

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        // Layanan yang sudah digunakan transaksi tidak boleh dihapus.
        // Relasi transaksi akan kita hubungkan saat membangun POS.

        $service->prices()->delete();
        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    public function toggleStatus(Service $service)
    {
        $service->update([
            'is_active' => !$service->is_active,
        ]);

        return redirect()
            ->route('services.index')
            ->with(
                'success',
                $service->is_active
                    ? 'Layanan berhasil diaktifkan.'
                    : 'Layanan berhasil dinonaktifkan.'
            );
    }
}
