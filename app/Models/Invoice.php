<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'total',
        'total_amount',
        'tax',
        'status',
        'payment_status',
        'issued_at',
        'due_date',
        'details',
        'payment_method',
        'payment_reference',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'tax' => 'decimal:2',
        'issued_at' => 'date',
        'due_date' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            $invoice->issued_at = $invoice->issued_at ?? now();
            $invoice->due_date = $invoice->due_date ?? now()->addDays(30);
        });

        // Supprimer la boucle infinie - calculateTotal sera appelé manuellement
    }

    public function calculateTotal()
    {
        $subtotal = $this->items()->sum('total');
        $this->total_amount = $subtotal + $this->tax;
        $this->total = $this->total_amount;
        
        // Utiliser saveQuietly pour éviter de déclencher les événements
        $this->saveQuietly();
        
        // Mettre à jour le statut de paiement
        $this->updatePaymentStatus();
    }

    public function updatePaymentStatus()
    {
        $totalPaid = $this->payments()->sum('amount');
        
        if ($totalPaid >= $this->total_amount) {
            $this->payment_status = 'paid';
        } elseif ($totalPaid > 0) {
            $this->payment_status = 'partial';
        } else {
            $this->payment_status = 'pending';
        }
        
        $this->saveQuietly();
    }

    public function getPaidAmount()
    {
        return $this->payments()->sum('amount');
    }

    public function getRemainingAmount()
    {
        return max(0, $this->total_amount - $this->getPaidAmount());
    }

    public function isFullyPaid()
    {
        return $this->getPaidAmount() >= $this->total_amount;
    }

    public function isPartiallyPaid()
    {
        $paid = $this->getPaidAmount();
        return $paid > 0 && $paid < $this->total_amount;
    }

    public static function generateForPatient(Patient $patient)
    {
        $invoice = self::create([
            'patient_id' => $patient->id,
            'total_amount' => 0,
            'tax' => 0,
        ]);

        // Ajouter les consultations récentes
        $consultations = $patient->consultations()
            ->whereDoesntHave('invoiceItems')
            ->get();

        foreach ($consultations as $consultation) {
            $service = Service::where('name', 'Consultation générale')->first();
            if ($service) {
                $invoice->items()->create([
                    'description' => "Consultation du {$consultation->created_at->format('d/m/Y')}",
                    'quantity' => 1,
                    'unit_price' => $service->price,
                    'total' => $service->price,
                    'type' => 'consultation',
                ]);
            }
        }

        // Ajouter les examens récents
        $exams = $patient->exams()
            ->whereDoesntHave('invoiceItems')
            ->get();

        foreach ($exams as $exam) {
            $service = Service::where('name', 'Analyse de laboratoire')->first();
            if ($service) {
                $invoice->items()->create([
                    'description' => "Examen: {$exam->name}",
                    'quantity' => 1,
                    'unit_price' => $service->price,
                    'total' => $service->price,
                    'type' => 'exam',
                ]);
            }
        }

        $invoice->calculateTotal();
        return $invoice;
    }
}
