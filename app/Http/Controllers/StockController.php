<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Repositories\ProductRepository;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function __construct(
        private StockService $stock,
        private ProductRepository $products,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['type', 'status', 'search', 'from', 'to']);

        return view('stock.index', [
            'transactions' => $this->stock->history($filters),
            'products' => $this->products->allWithStock(),
            'filters' => $filters,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date'],
            'status' => ['nullable', 'in:pending,completed'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->stock->recordTransaction($validated, (int) $request->user()->id);

        return redirect()->route('stock.index')->with('success', 'Transaksi stok berhasil dicatat.');
    }

    public function confirm(StockTransaction $transaction): RedirectResponse
    {
        $this->stock->confirmTransaction($transaction);

        return back()->with('success', 'Transaksi stok berhasil dikonfirmasi.');
    }

    public function cancel(StockTransaction $transaction): RedirectResponse
    {
        $this->stock->cancelTransaction($transaction);

        return back()->with('success', 'Transaksi stok dibatalkan.');
    }

    public function opname(): View
    {
        return view('stock.opname', [
            'products' => $this->products->allWithStock(),
        ]);
    }

    public function storeOpname(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'physical_stock' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $product = Product::query()->findOrFail((int) $validated['product_id']);
        $tx = $this->stock->recordOpname(
            $product,
            (int) $validated['physical_stock'],
            (int) $request->user()->id,
            $validated['notes'] ?? null,
        );

        $message = $tx
            ? "Stock opname untuk {$product->name} berhasil dicatat."
            : "Stok fisik {$product->name} sudah sesuai dengan sistem.";

        return redirect()->route('stock.opname')->with('success', $message);
    }
}
