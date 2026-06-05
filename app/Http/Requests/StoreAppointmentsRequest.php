<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            // He cambiado a 'appointment_date' (singular) para coincidir con tu modelo
            'appointment_date' => 'required|date', 
            'appointment_time' => 'required',
            'reason'           => 'required|string|max:255',
            'id_patients'      => 'required|exists:patients,id',
            'id_doctors'       => 'required|exists:doctors,id',
            'status'           => 'required|string|max:50',
            'notes'            => 'nullable|string',
            'room'             => 'nullable|string|max:50', // Cambiado a nullable por seguridad
        ];
    }
}