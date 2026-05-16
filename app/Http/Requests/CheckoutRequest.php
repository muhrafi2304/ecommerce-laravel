<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shipping_address' => 'required|string|max:500',
            'courier' => 'required|string|max:100',
            'payment_proof' => 'required|file|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_address.required' => 'Shipping address is required',
            'courier.required' => 'Please select a courier',
            'payment_proof.required' => 'Payment proof is required',
            'payment_proof.mimes' => 'Payment proof must be a jpeg, png, jpg, or webp image',
            'payment_proof.max' => 'Payment proof must not exceed 2MB',
        ];
    }
}
