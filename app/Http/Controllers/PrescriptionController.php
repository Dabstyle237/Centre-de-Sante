<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Medication;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('search');

        $prescriptions = Prescription::with(['consultation.patient', 'consultation.doctor', 'items.medication'])
            ->when($q, function ($query) use ($q) {
                $query->whereHas('consultation.patient', fn ($q2) => $q2->where('name', 'like', "%{$q}%"))
                    ->orWhereHas('items.medication', fn ($q3) => $q3->where('name', 'like', "%{$q}%"));
            })
            ->latest()
            ->paginate(15);

        return view('prescriptions.index', compact('prescriptions', 'q'));
    }

    public function create(Request $request)
    {
        $consultations = Consultation::with(['patient', 'doctor'])
            ->orderByDesc('consulted_at')
            ->get();
        $medications = Medication::all();
        $consultationId = $request->get('consultation_id');

        return view('prescriptions.create', compact('consultations', 'medications', 'consultationId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'medications' => 'required|array|min:1',
            'medications.*.medication_id' => 'required|exists:medications,id',
            'medications.*.dosage' => 'required|string|max:255',
            'medications.*.duration' => 'nullable|string|max:255',
            'medications.*.instructions' => 'nullable|string',
        ]);

        $prescription = Prescription::create([
            'consultation_id' => $data['consultation_id'],
        ]);

        foreach ($data['medications'] as $medication) {
            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                'medication_id' => $medication['medication_id'],
                'dosage' => $medication['dosage'],
                'duration' => $medication['duration'] ?? null,
                'instructions' => $medication['instructions'] ?? null,
            ]);
        }

        return redirect()->route('prescriptions.index')->with('success', 'Ordonnance enregistrée avec ' . count($data['medications']) . ' médicament(s)');
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['consultation.patient', 'consultation.doctor', 'items.medication']);

        return view('prescriptions.show', compact('prescription'));
    }

    public function edit(Prescription $prescription)
    {
        $prescription->load('items');
        $consultations = Consultation::with(['patient', 'doctor'])
            ->orderByDesc('consulted_at')
            ->get();
        $medications = Medication::all();

        return view('prescriptions.edit', compact('prescription', 'consultations', 'medications'));
    }

    public function update(Request $request, Prescription $prescription)
    {
        $data = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'medications' => 'required|array|min:1',
            'medications.*.medication_id' => 'required|exists:medications,id',
            'medications.*.dosage' => 'required|string|max:255',
            'medications.*.duration' => 'nullable|string|max:255',
            'medications.*.instructions' => 'nullable|string',
        ]);

        $prescription->update([
            'consultation_id' => $data['consultation_id'],
        ]);

        // Supprimer les anciens items
        $prescription->items()->delete();

        // Ajouter les nouveaux items
        foreach ($data['medications'] as $medication) {
            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                'medication_id' => $medication['medication_id'],
                'dosage' => $medication['dosage'],
                'duration' => $medication['duration'] ?? null,
                'instructions' => $medication['instructions'] ?? null,
            ]);
        }

        return redirect()->route('prescriptions.index')->with('success', 'Ordonnance mise à jour avec ' . count($data['medications']) . ' médicament(s)');
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->items()->delete();
        $prescription->delete();

        return redirect()->route('prescriptions.index')->with('success', 'Ordonnance supprimée');
    }
}


