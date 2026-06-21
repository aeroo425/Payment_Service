<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $transaction = Transaction::create([
            'transaction_code' => 'TRX-SEED-0001',
            'cashier_id'       => 'USR-001',
            'customer_name'    => 'Pelanggan Umum',
            'payment_method'   => 'CASH',
            'status'           => 'lunas',
            'subtotal'         => 75000,
            'discount'         => 0,
            'total'            => 75000,
            'amount_paid'      => 100000,
            'change'           => 25000,
            'paid_at'          => now(),
        ]);

        TransactionItem::insert([
            [
                'transaction_id' => $transaction->id,
                'product_id'     => 1,
                'product_name'   => 'Beras Ramos 5kg',
                'quantity'       => 1,
                'price'          => 65000,
                'subtotal'       => 65000,
                'created_at'     => now(),
            ],
            [
                'transaction_id' => $transaction->id,
                'product_id'     => 7,
                'product_name'   => 'Minyak Goreng 1L',
                'quantity'       => 1,
                'price'          => 10000,
                'subtotal'       => 10000,
                'created_at'     => now(),
            ],
        ]);

        $this->command->info('Transaction seeded!');
    }
}
