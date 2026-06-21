<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_code', 'cart_id', 'cashier_id', 'customer_name',
        'payment_method', 'status',
        'subtotal', 'discount', 'total',
        'amount_paid', 'change', 'notes',
        'cancel_reason', 'paid_at',
    ];

    protected $casts = [
        'subtotal'    => 'float',
        'discount'    => 'float',
        'total'       => 'float',
        'amount_paid' => 'float',
        'change'      => 'float',
        'paid_at'     => 'datetime',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    // ─── RELATIONS ────────────────────────────────────────────────────────────
    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }

    // ─── SCOPES ───────────────────────────────────────────────────────────────
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('transaction_code', 'like', "%{$keyword}%")
              ->orWhere('customer_name', 'like', "%{$keyword}%");
        });
    }
}
