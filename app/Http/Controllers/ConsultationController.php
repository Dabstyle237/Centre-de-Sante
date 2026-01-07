<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('search');

        $consultations = Consultation::with(['patient', 'doctor', 'appointment'])
            ->when($q, function ($query) use ($q) {
                $query->whereHas('patient', fn ($q2) => $q2->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('doctor', fn ($q3) => $q3->where('name', 'like', "%{$q}%"));
            })
            ->latest('consulted_at')
            ->paginate(15);

        return view('consultations.index', compact('consultations', 'q'));
    }

    public function create(Request $request)
    {
        $patients = Patient::select('id', 'name')->get();
        $doctors = Doctor::select('id', 'name')->get();
        $appointments = Appointment::with(['patient', 'doctor'])
            ->orderByDesc('appointment_at')
            ->get();

        $appointmentId = $request->get('appointment_id');

        return view('consultations.create', compact('patients', 'doctors', 'appointments', 'appointmentId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'consulted_at' => 'nullable|date',
            'diagnosis' => 'nullable|string',
            'observations' => 'nullable|string',
            'treatment' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'blood_pressure' => 'nullable|string|max:50',
            'temperature' => 'nullable|numeric',
        ]);

        $data['consulted_at'] = $data['consulted_at'] ?? now();

        Consultation::create($data);

        return redirect()->route('consultations.index')->with('success', 'Consultation enregistrée');
    }

    public function show(Consultation $consultation)
    {
        $consultation->load(['patient', 'doctor', 'appointment', 'prescriptions.medication', 'exams']);

        return view('consultations.show', compact('consultation'));
    }

    public function edit(Consultation $consultation)
    {
        $patients = Patient::select('id', 'name')->get();
        $doctors = Doctor::select('id', 'name')->get();
        $appointments = Appointment::with(['patient', 'doctor'])
            ->orderByDesc('appointment_at')
            ->get();

        return view('consultations.edit', compact('consultation', 'patients', 'doctors', 'appointments'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'consulted_at' => 'nullable|date',
            'diagnosis' => 'nullable|string',
            'observations' => 'nullable|string',
            'treatment' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'blood_pressure' => 'nullable|string|max:50',
            'temperature' => 'nullable|numeric',
        ]);

        $consultation->update($data);

        return redirect()->route('consultations.index')->with('success', 'Consultation mise à jour');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();

        return redirect()->route('consultations.index')->with('success', 'Consultation supprimée');
    }
}


