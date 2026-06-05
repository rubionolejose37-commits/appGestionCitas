<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiagnosesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'description'    => 'required|string',
            'diagnosis_date' => 'required|date',        
            'id_patient'     => 'required|exists:patients,id',  
            'id_doctor'      => 'required|exists:doctors,id',   
            'severity'       => 'required|string|max:50',
            'recommendations'=> 'required|string',
            'diagnosis_type' => 'required|string|max:100',    
        ];
    }
}