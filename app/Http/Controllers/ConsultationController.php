<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consultation;
use App\Models\ConsultationRevision;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class ConsultationController extends Controller
{
    public function create(Patient $patient) { return view('consultations.create', compact('patient')); }
    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate(['observation' => ['required', 'string', 'max:20000'], 'prescription' => ['nullable', 'string', 'max:20000']]);
        $patient->consultations()->create($data + ['doctor_id' => $request->user()->id]);
        return redirect()->route('patients.show', $patient)->with('success', 'La consultation a été ajoutée à l’historique.');
    }
    public function edit(Consultation $consultation)
    {
        $consultation->load('revisions');
        return view('consultations.correct', compact('consultation'));
    }
    public function correct(Request $request, Consultation $consultation)
    {
        $data = $request->validate(['observation' => ['required', 'string', 'max:20000'], 'prescription' => ['nullable', 'string', 'max:20000'], 'reason' => ['required', 'string', 'max:500']]);
        DB::transaction(function () use ($data, $request, $consultation) {
            ConsultationRevision::create(['consultation_id' => $consultation->id, 'corrected_by' => $request->user()->id, 'revision_number' => (int) $consultation->revisions()->max('revision_number') + 1, 'observation' => $data['observation'], 'prescription' => $data['prescription'] ?? null, 'reason' => $data['reason']]);
        });
        return redirect()->route('patients.show', $consultation->patient_id)->with('success', 'La correction a été ajoutée. La version précédente est conservée.');
    }
}
