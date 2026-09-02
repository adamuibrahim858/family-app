<?php

namespace App\Http\Requests\Marriage;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMarriageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'husband_id' => 'sometimes|required|exists:husbands,id',
            'wife_id' => 'sometimes|required|exists:wives,id',
            'marriage_type' => 'sometimes|required|in:traditional,court,religious,customary',
            'status' => 'sometimes|required|in:in_marriage,in_divorce,widowed',
            'marriage_date' => 'nullable|date',
            'marriage_place' => 'nullable|string|max:255',
            'divorce_date' => 'nullable|date',
            'dowry' => 'nullable|numeric|min:0',
            'marriage_certificate' => 'nullable|string',
            'remarks' => 'nullable|string',
        ];
    }
}
