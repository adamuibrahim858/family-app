<?php

namespace App\Http\Requests\Person;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('person');
        return [
            'title' => 'nullable|string|max:30',
            'first_name' => 'sometimes|required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'gender' => 'sometimes|required|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'date_of_death' => 'nullable|date',
            'place_of_birth' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'lga' => 'nullable|string|max:255',
            'village' => 'nullable|string|max:255',
            'home_address' => 'nullable|string',
            'current_address' => 'nullable|string',
            'occupation' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255|unique:persons,email,' . $id,
            'religion' => 'nullable|string|max:255',
            'tribe' => 'nullable|string|max:255',
            'marital_status' => 'sometimes|required|in:single,married,divorced,widowed,separated',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'genotype' => 'nullable|in:AA,AS,SS,AC,SC',
            'biography' => 'nullable|string',
            'passport' => 'nullable|string',
            'father_id' => 'nullable|exists:persons,id',
            'mother_id' => 'nullable|exists:persons,id',
            'status' => 'sometimes|required|in:alive,dead,unknown',
        ];
    }
}
