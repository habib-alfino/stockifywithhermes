<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Repositories\ProductRepository;
use App\Repositories\StockTransactionRepository;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function __construct(
        private StockTransactionRepository $transactions,
        private ProductRepository $products,
    ) {}

    public function history(array $filters = [])
    {
        return $this->transactions->paginate($filters);
    }

    public function recordTransaction(array $data, int $userId): StockTransaction
    {
        $product = $this->products->findWithRelations((int) $data['product_id']);
        $status = $data['status'] ?? 'pending';

        if ($data['type'] === 'out' && $status === 'completed' && $product->current_stock < (int) $data['quantity']) {
            throw ValidationException::withMessages([
                'quantity' => "Stok {$product->name} hanya tersedia {$product->current_stock} unit.",
            ]);
        }

        $transaction = $this->transactions->create([
            'product_id' => $product->id,
            'user_id' => $userId,
            'type' => $data['type'],
            'quantity' => (int) $data['quantity'],
            'date' => $data['date'] ?? now()->toDateString(),
            'status' => $status,
            'notes' => $data['notes'] ?? null,
        ]);

        if ($status === 'completed') {
            $this->syncZeroStockTimestamp($product->fresh());
        }

        return $transaction;
    }

    public function confirmTransaction(StockTransaction $transaction): StockTransaction
    {
        if ($transaction->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Transaksi ini sudah diproses sebelumnya.',
            ]);
        }

        if ($transaction->type === 'out') {
            $currentStock = $transaction->product->current_stock;
            if ($currentStock < $transaction->quantity) {
                throw ValidationException::withMessages([
                    'status' => "Stok saat ini ({$currentStock}) tidak mencukupi untuk pengeluaran {$transaction->quantity} unit.",
                ]);
            }
        }

        $updated = $this->transactions->updateStatus($transaction, 'completed');
        $this->syncZeroStockTimestamp($transaction->product->fresh());

        return $updated;
    }

    public function cancelTransaction(StockTransaction $transaction): StockTransaction
    {
        if ($transaction->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Hanya transaksi berstatus pending yang dapat dibatalkan.',
            ]);
        }

        return $this->transactions->updateStatus($transaction, 'cancelled');
    }

    public function recordOpname(Product $product, int $physicalStock, int $userId, ?string $notes = null): ?StockTransaction
    {
        $diff = $physicalStock - $product->current_stock;
        if ($diff === 0) {
            return null;
        }

        $tx = $this->transactions->create([
            'product_id' => $product->id,
            'user_id' => $userId,
            'type' => $diff > 0 ? 'in' : 'out',
            'quantity' => abs($diff),
            'date' => now()->toDateString(),
            'status' => 'completed',
            'notes' => trim('Stock Opname: '.($notes ?: 'Penyesuaian stok fisik')),
        ]);

        $this->syncZeroStockTimestamp($product->fresh());

        return $tx;
    }

    private function syncZeroStockTimestamp(Product $product): void
    {
        $stock = $product->current_stock;
        if ($stock <= 0 && $product->zero_stock_since === null) {
            $product->update(['zero_stock_since' => now()]);
        } elseif ($stock > 0 && $product->zero_stock_since !== null) {
            $product->update(['zero_stock_since' => null]);
        }
    }
}
