<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ConsultationRevision;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function create(Patient $patient): View
    {
        return view('consultations.create', compact('patient'));
    }

    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $data = $request->validate([
            'observation' => ['required', 'string', 'max:20000'],
            'prescriptions' => ['sometimes', 'array'],
            'prescriptions.*' => ['required', 'array:label,quantity'],
            'prescriptions.*.label' => ['required', 'string', 'max:255'],
            'prescriptions.*.quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ]);

        DB::transaction(function () use ($data, $patient, $request): void {
            $consultation = $patient->consultations()->create([
                'doctor_id' => $request->user()->id,
                'observation' => $data['observation'],
            ]);

            $consultation->prescriptions()->createMany($data['prescriptions'] ?? []);
        });

        return redirect()->route('patients.show', $patient)->with('success', 'La consultation a été ajoutée à l’historique.');
    }

    public function edit(Consultation $consultation): View
    {
        $consultation->load(['revisions', 'prescriptions']);
        $prescriptionRows = old('prescriptions', $consultation->current_prescriptions);
        $prescriptionRows = is_array($prescriptionRows) ? $prescriptionRows : [];

        return view('consultations.correct', compact('consultation', 'prescriptionRows'));
    }

    public function correct(Request $request, Consultation $consultation): RedirectResponse
    {
        $data = $request->validate([
            'observation' => ['required', 'string', 'max:20000'],
            'prescriptions' => ['sometimes', 'array'],
            'prescriptions.*' => ['required', 'array:label,quantity'],
            'prescriptions.*.label' => ['required', 'string', 'max:255'],
            'prescriptions.*.quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'reason' => ['required', 'string', 'max:500'],
        ]);
        $prescriptions = array_values(array_map(
            fn (array $prescription): array => [
                'label' => $prescription['label'],
                'quantity' => (int) $prescription['quantity'],
            ],
            $data['prescriptions'] ?? [],
        ));

        DB::transaction(function () use ($data, $prescriptions, $request, $consultation): void {
            ConsultationRevision::create([
                'consultation_id' => $consultation->id,
                'corrected_by' => $request->user()->id,
                'revision_number' => (int) $consultation->revisions()->max('revision_number') + 1,
                'observation' => $data['observation'],
                'prescriptions_snapshot' => $prescriptions,
                'reason' => $data['reason'],
            ]);
        });

        return redirect()->route('patients.show', $consultation->patient_id)->with('success', 'La correction a été ajoutée. La version précédente est conservée.');
    }
}
