<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ComputerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', Rule::exists('customers', 'id')->whereNull('deleted_at')],
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'accessories' => ['nullable', 'string', 'max:255'],
            'problem' => ['required', 'string', 'max:20000'],
            'work_done' => ['nullable', 'string', 'max:20000'],
            'estimated_price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'received_at' => ['required', 'date'],
            'completed_at' => ['nullable', 'required_with:picked_up_at', 'date', 'after_or_equal:received_at'],
            'picked_up_at' => ['nullable', 'date', 'after_or_equal:completed_at'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'exists' => 'Izbrana :attribute ne obstaja.',
            'max' => 'Polje :attribute ima lahko največ :max znakov.',
            'estimated_price.max' => 'Cena je lahko največ :max €.',
            'numeric' => 'Polje :attribute mora biti število.',
            'min' => 'Polje :attribute mora biti najmanj :min.',
            'date' => 'Polje :attribute ni veljaven datum.',
            'completed_at.required_with' => 'Računalnik mora biti najprej dokončan, šele nato prevzet.',
            'completed_at.after_or_equal' => 'Datum dokončanja ne more biti pred datumom prejema.',
            'picked_up_at.after_or_equal' => 'Datum prevzema ne more biti pred datumom dokončanja.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_id' => 'stranka',
            'brand' => 'znamka',
            'model' => 'model',
            'serial_number' => 'serijska številka',
            'accessories' => 'priložena oprema',
            'problem' => 'opis okvare',
            'work_done' => 'opravljeno delo',
            'estimated_price' => 'predvidena cena',
            'received_at' => 'datum prejema',
            'completed_at' => 'datum dokončanja',
            'picked_up_at' => 'datum prevzema',
        ];
    }
}
