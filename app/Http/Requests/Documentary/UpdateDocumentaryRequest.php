<?php

namespace App\Http\Requests\Documentary;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentaryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'person_id' => 'sometimes|required|exists:persons,id',
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'photos' => 'nullable|array',
            'photos.*' => 'string',
            'video_url' => 'nullable|url',
            'document' => 'nullable|string',
            'published_date' => 'nullable|date',
            'status' => 'sometimes|required|in:draft,published,archived',
        ];
    }
}
