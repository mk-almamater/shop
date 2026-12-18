<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExtraRepairRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'max' => 'Polje :attribute je predolgo.',
            'numeric' => 'Polje :attribute mora biti število.',
            'min' => 'Polje :attribute ne sme biti negativno.',
        ];
    }

    public function attributes(): array
    {
        return [
            'description' => 'opis popravila',
            'price' => 'cena',
        ];
    }
}
