<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiagnosesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description'    => 'sometimes|required|string',
            'diagnosis_date' => 'sometimes|required|date',         
            'id_patient'     => 'sometimes|required|exists:patients,id',
            'id_doctor'      => 'sometimes|required|exists:doctors,id', 
            'severity'       => 'sometimes|required|string|max:50',
            'recommendations'=> 'sometimes|required|string',
            'diagnosis_type' => 'sometimes|required|string|max:100', 
        ];
    }
}