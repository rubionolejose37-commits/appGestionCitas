<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointments extends Model
{
    use HasFactory;

    protected $table = 'appointments';

    // ✅ Agrega esto
    protected $casts = [
        'appointment_date' => 'datetime',
    ];
    
    protected $fillable = [
        'id_patients', 
        'id_doctors', 
        'appointment_date', 
        'reason', 
        'status', 
        'room', 
        'notes'
    ];

    public function patient() {
        return $this->belongsTo(Patients::class, 'id_patients', 'id');
    }

    public function doctor() {
        return $this->belongsTo(Doctors::class, 'id_doctors', 'id');
    }
}