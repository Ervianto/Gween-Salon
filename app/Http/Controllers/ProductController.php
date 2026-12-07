<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk.
     */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        $totalProducts = Product::count();

        $retailProducts = Product::whereIn('product_type', [
            'retail',
            'both',
        ])->count();

        $materialProducts = Product::whereIn('product_type', [
            'material',
            'both',
        ])->count();

        $lowStockProducts = Product::whereColumn(
            'stock_quantity',
            '<=',
            'minimum_stock'
        )->count();

        return view('products.index', compact(
            'products',
            'totalProducts',
            'retailProducts',
            'materialProducts',
            'lowStockProducts'
        ));
    }

    /**
     * Form tambah produk.
     */
    public function create()
    {
        $categories = ProductCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru.
     * Stok awal otomatis dicatat ke stock_movements.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_category_id' => [
                'required',
                Rule::exists('product_categories', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],
            'barcode' => [
                'nullable',
                'string',
                'max:100',
                'unique:products,barcode',
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'product_type' => [
                'required',
                Rule::in(['retail', 'material', 'both']),
            ],
            'unit' => ['required', 'string', 'max:30'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => [
                'nullable',
                'required_if:product_type,retail,both',
                'numeric',
                'min:0',
            ],
            'stock_quantity' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $imagePath = $validated['image'] ?? null;

        try {
            DB::transaction(function () use ($validated) {
                $initialStock = (float) $validated['stock_quantity'];

                $product = Product::create([
                    ...$validated,
                    'sku' => 'TEMP-' . Str::uuid(),
                ]);

                $product->update([
                    'sku' => 'GW-P' . str_pad(
                        $product->id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    ),
                ]);

                // Catat stok awal sebagai penyesuaian persediaan.
                if ($initialStock > 0) {
                    StockMovement::create([
                        'product_id' => $product->id,
                        'type' => 'adjustment',
                        'quantity' => $initialStock,
                        'stock_before' => 0,
                        'stock_after' => $initialStock,
                        'unit_cost' => $validated['purchase_price'],
                        'reference_number' => 'SALDO-AWAL',
                        'notes' => 'Pencatatan stok awal saat produk dibuat.',
                        'created_by' => auth()->id(),
                    ]);
                }
            });
        } catch (\Throwable $e) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail produk.
     */
    public function show(Product $product)
    {
        $product->load('category');

        return view('products.show', compact('product'));
    }

    /**
     * Form edit produk.
     */
    public function edit(Product $product)
    {
        $categories = ProductCategory::where('is_active', true)
            ->orWhere('id', $product->product_category_id)
            ->orderBy('name')
            ->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Memperbarui data produk tanpa mengubah stok.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_category_id' => [
                'required',
                'exists:product_categories,id',
            ],
            'barcode' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'barcode')->ignore($product->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'product_type' => [
                'required',
                Rule::in(['retail', 'material', 'both']),
            ],
            'unit' => ['required', 'string', 'max:30'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => [
                'nullable',
                'required_if:product_type,retail,both',
                'numeric',
                'min:0',
            ],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
        ]);

        // Stok tidak diambil dari request.
        // Nilai stock_quantity tetap menggunakan data database.

        $oldImage = $product->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('products', 'public');

            $validated['image'] = $newImage;
        }

        try {
            $product->update($validated);
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        // Hapus foto lama setelah data berhasil diperbarui.
        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(Product $product)
    {
        // Produk yang masih memiliki stok tidak boleh dihapus.
        if ((float) $product->stock_quantity > 0) {
            return redirect()
                ->route('products.index')
                ->with(
                    'error',
                    'Produk tidak dapat dihapus karena masih memiliki stok. Kosongkan stok melalui Inventory atau nonaktifkan produk.'
                );
        }

        // Produk yang memiliki riwayat stok harus dipertahankan.
        if ($product->stockMovements()->exists()) {
            return redirect()
                ->route('products.index')
                ->with(
                    'error',
                    'Produk tidak dapat dihapus karena sudah memiliki riwayat pergerakan stok. Silakan nonaktifkan produk.'
                );
        }

        $image = $product->image;

        $product->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Mengaktifkan atau menonaktifkan produk.
     */
    public function toggleStatus(Product $product)
    {
        $product->update([
            'is_active' => !$product->is_active,
        ]);

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                $product->is_active
                    ? 'Produk berhasil diaktifkan.'
                    : 'Produk berhasil dinonaktifkan.'
            );
    }
}
