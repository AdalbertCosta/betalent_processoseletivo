<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool { return true; } // TODO: checar role
    public function rules(): array
    {
        return [
            'name'   => ['required','string','max:255'],
            'amount' => ['required','numeric','min:0'], // em reais
        ];
    }
}
