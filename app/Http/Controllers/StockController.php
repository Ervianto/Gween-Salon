<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StockController extends Controller
{
    /**
     * Menampilkan daftar stok produk.
     */
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->where('product_type', '!=', 'retail')
            ->orWhere(function ($q) {
                $q->where('product_type', 'retail');
            });

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->whereColumn('stock_quantity', '<=', 'minimum_stock');
            } elseif ($request->stock_status === 'available') {
                $query->whereColumn('stock_quantity', '>', 'minimum_stock');
            }
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        $totalProducts = Product::count();

        $lowStock = Product::whereColumn(
            'stock_quantity',
            '<=',
            'minimum_stock'
        )->count();

        $emptyStock = Product::where('stock_quantity', '<=', 0)->count();

        return view('inventory.index', compact(
            'products',
            'totalProducts',
            'lowStock',
            'emptyStock'
        ));
    }

    /**
     * Menampilkan formulir transaksi stok.
     */
    public function create(Request $request)
    {
        $type = $request->query('type', 'in');

        abort_unless(in_array($type, ['in', 'out']), 404);

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('inventory.create', compact('products', 'type'));
    }

    /**
     * Menyimpan transaksi stok masuk atau keluar.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'exists:products,id',
            ],
            'type' => [
                'required',
                Rule::in(['in', 'out']),
            ],
            'quantity' => [
                'required',
                'numeric',
                'gt:0',
                'max:999999999999',
            ],
            'unit_cost' => [
                'nullable',
                'numeric',
                'min:0',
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
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'quantity.required' => 'Jumlah stok wajib diisi.',
            'quantity.gt' => 'Jumlah stok harus lebih dari 0.',
            'type.required' => 'Jenis transaksi wajib dipilih.',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $stockBefore = (float) $product->stock_quantity;
            $quantity = (float) $validated['quantity'];

            if ($validated['type'] === 'in') {
                $stockAfter = $stockBefore + $quantity;
            } else {
                if ($quantity > $stockBefore) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'quantity' => 'Stok tidak mencukupi. Stok tersedia: '
                            . number_format($stockBefore, 3, ',', '.'),
                    ]);
                }

                $stockAfter = $stockBefore - $quantity;
            }

            $product->update([
                'stock_quantity' => $stockAfter,
            ]);

            StockMovement::create([
                'product_id' => $product->id,
                'type' => $validated['type'],
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'unit_cost' => $validated['unit_cost'] ?? null,
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Transaksi stok berhasil disimpan.');
    }

    /**
     * Menampilkan riwayat pergerakan stok.
     */
    public function history(Request $request)
    {
        $query = StockMovement::with(['product', 'creator'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $movements = $query->paginate(15)->withQueryString();

        return view('inventory.history', compact('movements'));
    }
}
