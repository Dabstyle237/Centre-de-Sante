<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'dob',
        'gender',
        'phone',
        'email',
        'address',
        'sexe',
        'marital_status',
        'emergency_contact_name',
        'emergency_contact_phone',
        'blood_group',
        'medical_history',
        'allergies',
        'medical_record_number',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}
