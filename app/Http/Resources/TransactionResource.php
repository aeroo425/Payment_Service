<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'                => $this->id,
            'transaction_code'  => $this->transaction_code,
            'cart_id'           => $this->cart_id,
            'cashier_id'        => $this->cashier_id,
            'customer_name'     => $this->customer_name,
            'payment_method'    => $this->payment_method,
            'status'            => $this->status,
            'subtotal'          => $this->subtotal,
            'discount'          => $this->discount,
            'total'             => $this->total,
            'amount_paid'       => $this->amount_paid,
            'change'            => $this->change,
            'notes'             => $this->notes,
            'cancel_reason'     => $this->when($this->status === 'batal', $this->cancel_reason),
            'paid_at'           => $this->paid_at?->toISOString(),
            'items'             => TransactionItemResource::collection($this->whenLoaded('items')),
            'created_at'        => $this->created_at->toISOString(),
            'updated_at'        => $this->updated_at->toISOString(),
        ];
    }
}
