<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Invoice;

// Create patient and doctor if not exists
$p = Patient::firstOrCreate(['email' => 'tp@example.com'], ['name' => 'Test Patient']);
$d = Doctor::firstOrCreate(['name' => 'Dr Test'], ['specialty' => 'General']);

// Create appointment and invoice
Appointment::create(['patient_id' => $p->id, 'doctor_id' => $d->id, 'appointment_at' => date('Y-m-d H:i:s', strtotime('+1 day')), 'reason' => 'Test', 'status' => 'scheduled']);
Invoice::create(['patient_id' => $p->id, 'total' => 100.00, 'status' => 'unpaid', 'issued_at' => date('Y-m-d')]);

echo "Test data created: Patient={$p->id} Doctor={$d->id}\n";
