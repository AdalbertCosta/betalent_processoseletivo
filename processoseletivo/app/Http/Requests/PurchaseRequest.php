<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'amount'      => ['nullable','integer','min:1'],
            'product_id'  => ['nullable','integer','exists:products,id'],
            'quantity'    => ['nullable','integer','min:1'],
            'name'        => ['required','string','max:255'],
            'email'       => ['required','email'],
            'card_number' => ['required','digits:16'],
            'cvv'         => ['required','digits:3'],
        ];
    }
}
