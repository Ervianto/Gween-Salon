<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['category', 'creator'])
            ->latest('expense_date')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('expense_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('expense_category_id', $request->category);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->end_date);
        }

        $expenses = $query->paginate(10)->withQueryString();

        $categories = ExpenseCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('expenses.index', compact(
            'expenses',
            'categories'
        ));
    }

    public function create()
    {
        $categories = ExpenseCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_category_id' => [
                'required',
                'exists:expense_categories,id',
            ],
            'expense_date' => [
                'required',
                'date',
            ],
            'description' => [
                'required',
                'string',
                'max:255',
            ],
            'amount' => [
                'required',
                'numeric',
                'min:1',
            ],
            'payment_method' => [
                'required',
                'in:cash,transfer,qris,debit,credit,other',
            ],
            'reference_number' => [
                'nullable',
                'string',
                'max:100',
            ],
            'receipt' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $category = ExpenseCategory::findOrFail(
            $validated['expense_category_id']
        );

        if (!$category->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'expense_category_id' => 'Kategori pengeluaran tidak aktif.',
                ]);
        }

        $receiptPath = null;

        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')
                ->store('expenses/receipts', 'public');
        }

        $expenseNumber = 'EXP-' . now()->format('YmdHis')
            . '-' . strtoupper(substr(uniqid(), -4));

        Expense::create([
            'expense_number' => $expenseNumber,
            'expense_category_id' => $validated['expense_category_id'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'reference_number' => $validated['reference_number'] ?? null,
            'receipt_path' => $receiptPath,
            'notes' => $validated['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Transaksi pengeluaran berhasil ditambahkan.');
    }

    public function show(Expense $expense)
    {
        $expense->load(['category', 'creator']);

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::where('is_active', true)
            ->orWhere('id', $expense->expense_category_id)
            ->orderBy('name')
            ->get();

        return view('expenses.edit', compact(
            'expense',
            'categories'
        ));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'expense_category_id' => [
                'required',
                'exists:expense_categories,id',
            ],
            'expense_date' => [
                'required',
                'date',
            ],
            'description' => [
                'required',
                'string',
                'max:255',
            ],
            'amount' => [
                'required',
                'numeric',
                'min:1',
            ],
            'payment_method' => [
                'required',
                'in:cash,transfer,qris,debit,credit,other',
            ],
            'reference_number' => [
                'nullable',
                'string',
                'max:100',
            ],
            'receipt' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $category = ExpenseCategory::findOrFail(
            $validated['expense_category_id']
        );

        if (!$category->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'expense_category_id' => 'Kategori pengeluaran tidak aktif.',
                ]);
        }

        $receiptPath = $expense->receipt_path;

        if ($request->hasFile('receipt')) {
            if ($receiptPath) {
                Storage::disk('public')->delete($receiptPath);
            }

            $receiptPath = $request->file('receipt')
                ->store('expenses/receipts', 'public');
        }

        $expense->update([
            'expense_category_id' => $validated['expense_category_id'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'reference_number' => $validated['reference_number'] ?? null,
            'receipt_path' => $receiptPath,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Transaksi pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense)
    {
        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }

        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Transaksi pengeluaran berhasil dihapus.');
    }
}