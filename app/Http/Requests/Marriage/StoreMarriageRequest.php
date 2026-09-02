<?php

namespace App\Http\Requests\Marriage;

use Illuminate\Foundation\Http\FormRequest;

class StoreMarriageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'husband_id' => 'required|exists:husbands,id',
            'wife_id' => 'required|exists:wives,id',
            'marriage_type' => 'required|in:traditional,court,religious,customary',
            'status' => 'required|in:in_marriage,in_divorce,widowed',
            'marriage_date' => 'nullable|date',
            'marriage_place' => 'nullable|string|max:255',
            'divorce_date' => 'nullable|date|after_or_equal:marriage_date',
            'dowry' => 'nullable|numeric|min:0',
            'marriage_certificate' => 'nullable|string',
            'remarks' => 'nullable|string',
        ];
    }
}
