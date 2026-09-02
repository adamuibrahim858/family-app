<?php

namespace App\Http\Requests\Gallery;

use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'person_id' => 'required|exists:persons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photos' => 'required|array',
            'photos.*' => 'string',
            'cover_photo' => 'nullable|string',
        ];
    }
}
