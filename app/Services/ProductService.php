<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Repositories\StockTransactionRepository;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function __construct(
        private ProductRepository $products,
        private StockTransactionRepository $transactions,
    ) {}

    public function list(array $filters = [])
    {
        return $this->products->paginate($filters);
    }

    public function find(int $id): Product
    {
        return $this->products->findWithRelations($id);
    }

    public function create(array $data, int $userId): Product
    {
        return DB::transaction(function () use ($data, $userId) {
            $initialStock = (int) ($data['initial_stock'] ?? 0);
            $attributes = $data['attributes'] ?? [];
            unset($data['initial_stock'], $data['attributes']);

            if (empty($data['sku'])) {
                $data['sku'] = $this->generateUniqueSku();
            }

            $product = $this->products->create($data);
            $this->products->syncAttributes($product, $attributes);

            if ($initialStock > 0) {
                $this->transactions->create([
                    'product_id' => $product->id,
                    'user_id' => $userId,
                    'type' => 'in',
                    'quantity' => $initialStock,
                    'date' => now()->toDateString(),
                    'status' => 'completed',
                    'notes' => 'Stok awal produk',
                ]);
                $product->update(['zero_stock_since' => null]);
            } else {
                $product->update(['zero_stock_since' => now()]);
            }

            return $product;
        });
    }

    private function generateUniqueSku(): string
    {
        $nextNumber = (int) Product::query()->max('id') + 1;
        do {
            $candidate = 'STK-'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Product::query()->where('sku', $candidate)->exists());

        return $candidate;
    }

    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $attributes = $data['attributes'] ?? [];
            unset($data['attributes']);

            $updated = $this->products->update($product, $data);
            $this->products->syncAttributes($updated, $attributes);

            return $updated;
        });
    }

    public function delete(Product $product): void
    {
        $this->products->delete($product);
    }

    public function exportRows(): array
    {
        return $this->products->allWithStock()->map(fn (Product $p) => [
            $p->sku,
            $p->name,
            $p->category?->name ?? '-',
            $p->supplier?->name ?? '-',
            $p->current_stock,
            $p->minimum_stock,
            $p->purchase_price,
            $p->selling_price,
        ])->toArray();
    }
}
