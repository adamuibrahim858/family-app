<?php

namespace App\Http\Requests\Gallery;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGalleryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'person_id' => 'sometimes|required|exists:persons,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'photos' => 'nullable|array',
            'photos.*' => 'string',
            'cover_photo' => 'nullable|string',
        ];
    }
}
