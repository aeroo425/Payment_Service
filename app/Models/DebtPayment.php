<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class DebtPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'customer_name',
        'customer_phone',
        'original_amount',
        'paid_amount',
        'remaining_amount',
        'status',
        'due_date',
        'notes',
    ];

    protected $casts = [
        'original_amount'  => 'float',
        'paid_amount'      => 'float',
        'remaining_amount' => 'float',
        'due_date'         => 'date',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function payments()
    {
        return $this->hasMany(DebtPayment::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeBelumLunas($query)
    {
        return $query->where('status', 'belum_lunas');
    }
}
