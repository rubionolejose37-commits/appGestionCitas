<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Obtenemos el ID del médico desde la URL de la ruta para poder ignorarlo en la regla unique
        $doctorId = $this->route('doctor');

        return [
            'first_name'          => 'sometimes|required|string|max:100',
            'last_name'           => 'sometimes|required|string|max:100',
            'specialty'           => 'sometimes|required|string|max:100',
            'phone'               => 'sometimes|required|string|max:20',
            'email'               => 'sometimes|required|email|unique:doctors,email,' . $doctorId,
            'license_number'      => 'sometimes|required|string|unique:doctors,license_number,' . $doctorId . '|max:50',
            'years_of_experience' => 'sometimes|required|integer|min:0',
        ];
    }
}