<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnoses extends Model
{
    use HasFactory;

    protected $table = 'diagnoses';

    protected $fillable = [
        'description',
        'diagnosis_date',
        'id_patient', 
        'id_doctor',    
        'severity',
        'recommendations',
        'diagnosis_type'
    ];

    protected $casts = [
        'diagnosis_date' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patients::class, 'id_patient', 'id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctors::class, 'id_doctor', 'id');
    }

    public function treatments()
    {
        return $this->hasMany(Treatments::class, 'id_diagnosis');
    }
}