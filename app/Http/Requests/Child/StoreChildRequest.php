<?php

namespace App\Http\Requests\Child;

use Illuminate\Foundation\Http\FormRequest;

class StoreChildRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'marriage_id' => 'required|exists:marriages,id',
            'person_id' => 'required|exists:persons,id|unique:children,person_id',
            'wedlock' => 'boolean',
            'birth_order' => 'nullable|integer|min:1',
            'adopted' => 'boolean',
            'status' => 'required|in:alive,dead',
        ];
    }
}
