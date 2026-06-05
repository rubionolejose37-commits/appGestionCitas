<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treatments extends Model
{
    use HasFactory;

    protected $table = 'treatments';

    protected $fillable = [
        'name',
        'description',
        'duration',
        'id_diagnosis',
        'id_doctor',
        'status',
        'administration_frequency'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function diagnosis()
    {
        return $this->belongsTo(Diagnoses::class, 'id_diagnosis', 'id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctors::class, 'id_doctor', 'id');
    }

    public function medications()
    {
        return $this->hasMany(Medications::class, 'id_treatment'); 
    }
}