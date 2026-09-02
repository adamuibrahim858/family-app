<?php

namespace App\Http\Requests\Child;

use Illuminate\Foundation\Http\FormRequest;

class UpdateChildRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('child');
        return [
            'marriage_id' => 'sometimes|required|exists:marriages,id',
            'person_id' => 'sometimes|required|exists:persons,id|unique:children,person_id,' . $id,
            'wedlock' => 'boolean',
            'birth_order' => 'nullable|integer|min:1',
            'adopted' => 'boolean',
            'status' => 'sometimes|required|in:alive,dead',
        ];
    }
}
