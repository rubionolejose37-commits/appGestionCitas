<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctors extends Model
{
    use HasFactory;

    protected $table = 'doctors';

    protected $fillable = [
        'first_name',
        'last_name',
        'specialty',
        'phone',
        'email',
        'license_number',
        'years_of_experience'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointments::class, 'id_doctors'); 
    }

    public function diagnoses()
    {
        return $this->hasMany(Diagnoses::class, 'id_doctor'); 
    }

    public function treatments()
    {
        return $this->hasMany(Treatments::class, 'id_doctor'); 
    }
}