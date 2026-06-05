<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

   public function rules(): array
{
    return [
        'id_patients'      => 'required|exists:patients,id',
        'id_doctors'       => 'required|exists:doctors,id',
        'appointment_date' => 'required|date',
        'appointment_time' => 'required',
        'reason'           => 'required|string|max:255',
        'status'           => 'required|string|max:50',
    ];
}
}