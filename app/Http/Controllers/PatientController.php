<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $patients = Patient::query()->when($search, fn ($query) => $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%")->orWhere('patient_number', 'like', "%{$search}%");
        }))->withCount('consultations')->orderBy('last_name')->paginate(10)->withQueryString();

        return view('patients.index', compact('patients', 'search'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $patientNumber = '';
        do {
            $patientNumber = Str::upper(Str::random(8));
        } while (Patient::where('patient_number', $patientNumber)->exists());
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);
        $patient = Patient::create(['patient_number' => 'PAT-'.$patientNumber] + $data);

        return redirect()->route('patients.show', $patient)->with('success', 'La fiche patient a été créée.');
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'consultations.doctor',
            'consultations.revisions.editor',
            'consultations.prescriptions',
            'appointments.doctor',
        ]);

        return view('patients.show', compact('patient'));
    }
}
