<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('search');
        $doctors = Doctor::when($q, fn($query) => $query->where('name', 'like', "%{$q}%"))->paginate(15);
        return view('doctors.index', compact('doctors', 'q'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|unique:doctors,email',
            'code' => 'nullable|string|max:100|unique:doctors,code',
            'availability' => 'nullable|string|max:255',
            'room' => 'nullable|string|max:100',
            'status' => 'nullable|string|max:50',
        ]);
        Doctor::create($data);
        return redirect()->route('doctors.index')->with('success', 'Médecin créé');
    }

    public function show(Doctor $doctor)
    {
        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|unique:doctors,email,' . $doctor->id,
            'code' => 'nullable|string|max:100|unique:doctors,code,' . $doctor->id,
            'availability' => 'nullable|string|max:255',
            'room' => 'nullable|string|max:100',
            'status' => 'nullable|string|max:50',
        ]);
        $doctor->update($data);
        return redirect()->route('doctors.index')->with('success', 'Médecin mis à jour');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Médecin supprimé');
    }
}
