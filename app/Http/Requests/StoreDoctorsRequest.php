<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'          => 'required|string|max:100',
            'last_name'           => 'required|string|max:100',
            'specialty'           => 'required|string|max:100',
            'phone'               => 'required|string|max:20',
            'email'               => 'required|email|unique:doctors,email',
            'license_number'      => 'required|string|unique:doctors,license_number|max:50',
            'years_of_experience' => 'required|integer|min:0',
        ];
    }
}