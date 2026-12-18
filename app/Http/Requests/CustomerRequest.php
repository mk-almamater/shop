<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company' => ['nullable', 'string', 'max:255'],
            'tax_number' => ['nullable', 'string', 'max:20'],
            // ime in priimek sta obvezna samo, če ni vpisano podjetje
            'first_name' => ['nullable', 'required_without:company', 'string', 'max:255'],
            'last_name' => ['nullable', 'required_without:company', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'note' => ['nullable', 'string', 'max:20000'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'required_without' => 'Vpišite ime in priimek ali pa ime podjetja.',
            'max' => 'Polje :attribute ima lahko največ :max znakov.',
            'email' => 'Polje :attribute mora biti veljaven e-poštni naslov.',
        ];
    }

    public function attributes(): array
    {
        return [
            'company' => 'podjetje',
            'tax_number' => 'davčna številka',
            'first_name' => 'ime',
            'last_name' => 'priimek',
            'phone' => 'telefon',
            'email' => 'e-pošta',
            'note' => 'opomba',
        ];
    }
}
