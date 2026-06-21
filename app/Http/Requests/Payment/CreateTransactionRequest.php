<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cart_id'        => 'required|integer',
            'cashier_id'     => 'nullable|string',
            'customer_name'  => 'nullable|string|max:100',
            'payment_method' => 'required|in:CASH,TRANSFER',
            'amount_paid'    => 'required|numeric|min:0',
            'notes'          => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.in' => 'Metode bayar tidak valid. Pilih: CASH atau TRANSFER',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
