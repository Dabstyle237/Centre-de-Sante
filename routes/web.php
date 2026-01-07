<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Patients - Accessible par tous
    Route::resource('patients', PatientController::class);

    // Doctors - Uniquement admin
    Route::resource('doctors', DoctorController::class)->middleware('role:admin');

    // Appointments - Accessible par tous
    Route::resource('appointments', AppointmentController::class);

    // Medications - Uniquement admin
    Route::resource('medications', MedicationController::class)->middleware('role:admin');

    // Invoices - Uniquement admin
    Route::resource('invoices', InvoiceController::class)->middleware('role:admin');

    // Consultations - Accessible par tous
    Route::resource('consultations', ConsultationController::class);

    // Ordonnances / Prescriptions - Uniquement admin
    Route::resource('prescriptions', PrescriptionController::class)->middleware('role:admin');

    // Paiements - Uniquement admin
    Route::resource('payments', PaymentController::class)->middleware('role:admin');
    Route::get('invoices/{invoice}/payment', [PaymentController::class, 'createForInvoice'])->middleware('role:admin')->name('invoices.payment.create');

    // Examens / Analyses - Uniquement admin
    Route::resource('exams', ExamController::class)->middleware('role:admin');
});

require __DIR__.'/auth.php';
