<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;

class TransactionService
{
    // ─── CREATE TRANSACTION ───────────────────────────────────────────────────
    public function create(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {

            $cartResponse = Http::get(
                env('CART_SERVICE_URL') . '/api/carts/' . $data['cart_id']
            );

            if (!$cartResponse->successful()) {
                abort(404, 'Cart tidak ditemukan');
            }

            $cart = $cartResponse->json();

            if (empty($cart['items'])) {
                abort(400, 'Cart kosong');
            }

            $subtotal = $cart['total'];
            $total    = $cart['total'];
            $items    = $cart['items'];

            $paymentMethod = $data['payment_method'];
            $amountPaid    = $data['amount_paid'];

            if ($paymentMethod === 'CASH' && $amountPaid < $total) {
                abort(400, 'Uang yang dibayarkan kurang dari total transaksi');
            }

            $change = 0;
            $status = 'pending';

            if ($paymentMethod === 'CASH') {
                $change = $amountPaid - $total;
                $status = 'lunas';
            } elseif ($paymentMethod === 'TRANSFER') {
                $status = $amountPaid >= $total
                    ? 'lunas'
                    : 'pending';
            }

            $transaction = Transaction::create([
                'transaction_code' => $this->generateTransactionCode(),
                'cart_id'          => $data['cart_id'],
                'cashier_id'       => $data['cashier_id'] ?? null,
                'customer_name'    => $data['customer_name'] ?? null,
                'payment_method'   => $paymentMethod,
                'status'           => $status,
                'subtotal'         => $subtotal,
                'discount'         => 0,
                'total'            => $total,
                'amount_paid'      => $amountPaid,
                'change'           => $change,
                'notes'            => $data['notes'] ?? null,
                'paid_at'          => $status === 'lunas'
                    ? now()
                    : null,
            ]);

            $transactionItems = collect($items)->map(function ($item) use ($transaction) {

                return [
                    'transaction_id' => $transaction->id,
                    'product_id'     => $item['product_id'],
                    'product_name'   => $item['product_name'],
                    'quantity'       => $item['qty'],
                    'price'          => $item['price'],
                    'subtotal'       => $item['subtotal'],
                    'created_at'     => now(),
                ];
            });

            TransactionItem::insert(
                $transactionItems->toArray()
            );

            return $transaction->load('items');
        });
    }

    // ─── CONFIRM PAYMENT ──────────────────────────────────────────────────────
    public function confirm(int $id, array $data): Transaction
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->status === 'lunas') {
            abort(400, 'Transaksi sudah lunas');
        }

        if ($transaction->status === 'batal') {
            abort(400, 'Transaksi sudah dibatalkan');
        }

        $amountPaid = $data['amount_paid'];

        if ($amountPaid < $transaction->total) {
            abort(400, 'Jumlah pembayaran kurang dari total transaksi');
        }

        $transaction->update([
            'amount_paid' => $amountPaid,
            'status'      => 'lunas',
            'paid_at'     => now(),
        ]);

        return $transaction->fresh('items');
    }

    // ─── CANCEL TRANSACTION ───────────────────────────────────────────────────
    public function cancel(int $id, array $data): Transaction
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->status === 'lunas') {
            abort(400, 'Transaksi yang sudah lunas tidak bisa dibatalkan');
        }

        if ($transaction->status === 'batal') {
            abort(400, 'Transaksi sudah dibatalkan sebelumnya');
        }

        $transaction->update([
            'status'        => 'batal',
            'cancel_reason' => $data['cancel_reason'],
        ]);

        return $transaction->fresh('items');
    }

    // ─── LIST TRANSAKSI ───────────────────────────────────────────────────────
    public function list(array $filters): LengthAwarePaginator
    {
        $query = Transaction::with('items')->latest();

        if (!empty($filters['status'])) {
            $query->status($filters['status']);
        }

        if (!empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        if (!empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        return $query->paginate(
            $filters['limit'] ?? 20
        );
    }

    // ─── FIND BY ID ───────────────────────────────────────────────────────────
    public function findById(int $id): Transaction
    {
        return Transaction::with('items')
            ->findOrFail($id);
    }

    // ─── FIND BY CODE ─────────────────────────────────────────────────────────
    public function findByCode(string $code): Transaction
    {
        return Transaction::with('items')
            ->where('transaction_code', $code)
            ->firstOrFail();
    }

    // ─── GENERATE CODE ────────────────────────────────────────────────────────
    private function generateTransactionCode(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd');

        $last = Transaction::where(
            'transaction_code',
            'like',
            $prefix . '-%'
        )
        ->orderByDesc('transaction_code')
        ->value('transaction_code');

        $seq = $last
            ? ((int) substr($last, -4)) + 1
            : 1;

        return $prefix . '-' .
            str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
