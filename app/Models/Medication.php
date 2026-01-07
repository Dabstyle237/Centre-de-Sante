<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medication extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'quantity',
        'price',
        'expiration_date',
        'min_stock',
        'supplier',
        'category',
        'default_dosage',
        'default_duration',
        'default_instructions',
    ];

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function prescriptionItems()
    {
        return $this->hasMany(PrescriptionItem::class);
    }
}
