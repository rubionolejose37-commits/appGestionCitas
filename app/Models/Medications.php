<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medications extends Model
{
    use HasFactory;

    protected $table = 'medications';

    protected $fillable = [
        'name',
        'dosage',
        'frequency',
        'duration',
        'id_treatment',
        'provider',
        'side_effects'
    ];

    public function treatment()
    {
        return $this->belongsTo(Treatments::class, 'id_treatment');
    }
}