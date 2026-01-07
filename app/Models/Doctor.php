<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialty',
        'phone',
        'email',
        'code',
        'availability',
        'room',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($doctor) {
            if (empty($doctor->code)) {
                $doctor->code = self::generateMatricule();
            }
        });
    }

    public static function generateMatricule()
    {
        $prefix = 'MED';
        $year = date('Y');
        $lastDoctor = self::where('code', 'like', $prefix . $year . '%')
            ->orderBy('code', 'desc')
            ->first();

        if ($lastDoctor) {
            $lastNumber = intval(substr($lastDoctor->code, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $year . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}
