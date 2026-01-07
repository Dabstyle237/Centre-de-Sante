<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('search');
        $patients = Patient::when($q, fn($query) => $query->where('name', 'like', "%{$q}%"))->paginate(15);
        return view('patients.index', compact('patients', 'q'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:patients,email',
            'phone' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'sexe' => 'nullable|string|max:20',
            'marital_status' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:50',
            'blood_group' => 'nullable|string|max:5',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
            'medical_record_number' => 'nullable|string|max:100|unique:patients,medical_record_number',
        ]);
        Patient::create($data);
        return redirect()->route('patients.index')->with('success', 'Patient créé');
    }

    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:patients,email,' . $patient->id,
            'phone' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'sexe' => 'nullable|string|max:20',
            'marital_status' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:50',
            'blood_group' => 'nullable|string|max:5',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
            'medical_record_number' => 'nullable|string|max:100|unique:patients,medical_record_number,' . $patient->id,
        ]);
        $patient->update($data);
        return redirect()->route('patients.index')->with('success', 'Patient mis à jour');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient supprimé');
    }
}
