<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $products,
        private CategoryService $categories,
        private SupplierService $suppliers,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category_id']);

        return view('products.index', [
            'products' => $this->products->list($filters),
            'categories' => $this->categories->all(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('products.form', [
            'product' => new Product(['minimum_stock' => 5]),
            'categories' => $this->categories->all(),
            'suppliers' => $this->suppliers->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request, true);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }
        $this->products->create($validated, (int) $request->user()->id);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        return view('products.show', [
            'product' => $this->products->find($product->id),
        ]);
    }

    public function edit(Product $product): View
    {
        return view('products.form', [
            'product' => $this->products->find($product->id),
            'categories' => $this->categories->all(),
            'suppliers' => $this->suppliers->all(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, false, $product->id);
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }
        $this->products->update($product, $validated);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->products->delete($product);

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 2 || empty(trim((string) $row[0])) || empty(trim((string) $row[1]))) {
                continue;
            }

            $sku = trim((string) $row[0]);
            $name = trim((string) $row[1]);
            $categoryName = trim((string) ($row[2] ?? 'Umum')) ?: 'Umum';
            $supplierName = trim((string) ($row[3] ?? ''));
            $initialStock = max(0, (int) ($row[4] ?? 0));
            $minimumStock = max(0, (int) ($row[5] ?? 5));
            $purchasePrice = max(0, (float) ($row[6] ?? 0));
            $sellingPrice = max(0, (float) ($row[7] ?? 0));

            $category = Category::query()->firstOrCreate(['name' => $categoryName]);
            $supplier = $supplierName !== '' ? Supplier::query()->firstOrCreate(['name' => $supplierName]) : null;

            $existing = Product::query()->where('sku', $sku)->first();
            if ($existing) {
                $existing->update([
                    'name' => $name,
                    'category_id' => $category->id,
                    'supplier_id' => $supplier?->id,
                    'minimum_stock' => $minimumStock,
                    'purchase_price' => $purchasePrice,
                    'selling_price' => $sellingPrice,
                ]);
            } else {
                $this->products->create([
                    'sku' => $sku,
                    'name' => $name,
                    'category_id' => $category->id,
                    'supplier_id' => $supplier?->id,
                    'minimum_stock' => $minimumStock,
                    'purchase_price' => $purchasePrice,
                    'selling_price' => $sellingPrice,
                    'initial_stock' => $initialStock,
                ], (int) $request->user()->id);
            }
            $imported++;
        }

        fclose($handle);

        return redirect()->route('products.index')->with('success', "{$imported} baris produk berhasil diimpor.");
    }

    public function export(): StreamedResponse
    {
        $rows = $this->products->exportRows();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['SKU', 'Nama Produk', 'Kategori', 'Supplier', 'Stok Saat Ini', 'Stok Minimum', 'Harga Beli', 'Harga Jual']);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, 'stockify-produk-'.now()->format('Y-m-d').'.csv');
    }

    private function validateProduct(Request $request, bool $isCreate, ?int $productId = null): array
    {
        $skuRule = 'unique:products,sku'.($productId ? ','.$productId : '');

        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'sku' => [$isCreate ? 'nullable' : 'required', 'string', 'max:50', $skuRule],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'attributes' => ['nullable', 'array'],
            'attributes.*.name' => ['nullable', 'string', 'max:100'],
            'attributes.*.value' => ['nullable', 'string', 'max:255'],
        ];

        if ($isCreate) {
            $rules['initial_stock'] = ['nullable', 'integer', 'min:0'];
        }

        return $request->validate($rules);
    }
}
