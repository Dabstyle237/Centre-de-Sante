<?php

namespace App\Http\Controllers;

use App\Models\Medication;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('search');
        $medications = Medication::when($q, fn($query) => $query->where('name', 'like', "%{$q}%"))->paginate(15);
        return view('medications.index', compact('medications', 'q'));
    }

    public function create()
    {
        return view('medications.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'nullable|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            'expiration_date' => 'nullable|date',
            'min_stock' => 'nullable|integer|min:0',
            'supplier' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'default_dosage' => 'nullable|string|max:255',
            'default_duration' => 'nullable|string|max:255',
            'default_instructions' => 'nullable|string',
        ]);
        Medication::create($data);
        return redirect()->route('medications.index')->with('success', 'Médicament créé avec ses valeurs par défaut');
    }

    public function show(Medication $medication)
    {
        return view('medications.show', compact('medication'));
    }

    public function edit(Medication $medication)
    {
        return view('medications.edit', compact('medication'));
    }

    public function update(Request $request, Medication $medication)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'nullable|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            'expiration_date' => 'nullable|date',
            'min_stock' => 'nullable|integer|min:0',
            'supplier' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'default_dosage' => 'nullable|string|max:255',
            'default_duration' => 'nullable|string|max:255',
            'default_instructions' => 'nullable|string',
        ]);
        $medication->update($data);
        return redirect()->route('medications.index')->with('success', 'Médicament mis à jour avec ses valeurs par défaut');
    }

    public function destroy(Medication $medication)
    {
        $medication->delete();
        return redirect()->route('medications.index')->with('success', 'Médicament supprimé');
    }
}
