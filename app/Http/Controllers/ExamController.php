<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('search');

        $exams = Exam::with('consultation.patient')
            ->when($q, function ($query) use ($q) {
                $query->where('type', 'like', "%{$q}%")
                    ->orWhereHas('consultation.patient', fn ($q2) => $q2->where('name', 'like', "%{$q}%"));
            })
            ->latest('exam_date')
            ->paginate(15);

        return view('exams.index', compact('exams', 'q'));
    }

    public function create(Request $request)
    {
        $consultations = Consultation::with('patient')
            ->orderByDesc('consulted_at')
            ->get();
        $consultationId = $request->get('consultation_id');

        return view('exams.create', compact('consultations', 'consultationId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'type' => 'required|string|max:255',
            'result' => 'nullable|string',
            'exam_date' => 'nullable|date',
        ]);

        Exam::create($data);

        return redirect()->route('exams.index')->with('success', 'Examen enregistré');
    }

    public function show(Exam $exam)
    {
        $exam->load('consultation.patient');

        return view('exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $consultations = Consultation::with('patient')
            ->orderByDesc('consulted_at')
            ->get();

        return view('exams.edit', compact('exam', 'consultations'));
    }

    public function update(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'type' => 'required|string|max:255',
            'result' => 'nullable|string',
            'exam_date' => 'nullable|date',
        ]);

        $exam->update($data);

        return redirect()->route('exams.index')->with('success', 'Examen mis à jour');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();

        return redirect()->route('exams.index')->with('success', 'Examen supprimé');
    }
}


