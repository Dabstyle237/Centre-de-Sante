<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('search');
        $appointments = Appointment::with(['patient','doctor'])
            ->when($q, fn($query) => $query->whereHas('patient', fn($q2) => $q2->where('name', 'like', "%{$q}%")))
            ->paginate(15);
        return view('appointments.index', compact('appointments', 'q'));
    }

    public function create()
    {
        $patients = Patient::select('id','name')->get();
        $doctors = Doctor::select('id','name')->get();
        return view('appointments.create', compact('patients','doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_at' => 'required|date',
            'reason' => 'nullable|string',
            'type' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
        ]);
        Appointment::create($data);
        return redirect()->route('appointments.index')->with('success', 'Rendez-vous créé');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'consultation']);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::select('id','name')->get();
        $doctors = Doctor::select('id','name')->get();
        return view('appointments.edit', compact('appointment','patients','doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_at' => 'required|date',
            'reason' => 'nullable|string',
            'type' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
        ]);
        $appointment->update($data);
        return redirect()->route('appointments.index')->with('success', 'Rendez-vous mis à jour');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Rendez-vous supprimé');
    }
}
