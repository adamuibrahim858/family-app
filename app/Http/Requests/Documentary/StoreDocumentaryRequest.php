<?php

namespace App\Http\Requests\Documentary;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentaryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'person_id' => 'required|exists:persons,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'photos' => 'nullable|array',
            'photos.*' => 'string',
            'video_url' => 'nullable|url',
            'document' => 'nullable|string',
            'published_date' => 'nullable|date',
            'status' => 'required|in:draft,published,archived',
        ];
    }
}
