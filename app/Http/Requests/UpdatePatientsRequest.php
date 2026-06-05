<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'    => 'sometimes|required|string|max:100',
            'last_name'     => 'sometimes|required|string|max:100',
            'date_of_birth' => 'sometimes|required|date|date_format:Y-m-d',
            'gender'        => 'sometimes|required|string|max:20',
            'phone'         => 'sometimes|required|string|max:20',
            'address'       => 'sometimes|required|string|max:255',
            'blood_type'    => 'sometimes|required|string|max:10',
        ];
    }
}