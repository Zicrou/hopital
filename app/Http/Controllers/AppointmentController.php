<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(): View
    {
        $appointments = Appointment::query()
            ->with(['patient:id,first_name,last_name,patient_number', 'doctor:id,name'])
            ->orderBy('scheduled_at')
            ->paginate(20);

        return view('appointments.index', compact('appointments'));
    }

    public function create(Request $request): View
    {
        $patients = Patient::query()->orderBy('last_name')->orderBy('first_name')->get();
        $doctors = User::query()->where('role', 'doctor')->orderBy('name')->get(['id', 'name']);
        $selectedPatientId = old('patient_id', $request->query('patient_id'));
        $selectedDoctorId = old('doctor_id', $request->user()->role === 'doctor' ? $request->user()->id : null);

        return view('appointments.create', compact('patients', 'doctors', 'selectedPatientId', 'selectedDoctorId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'doctor')],
            'scheduled_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:now'],
            'reason' => ['nullable', 'string', 'max:1000'],
            'voice_reminder_consent' => ['sometimes', 'boolean'],
        ]);


        $patient = Patient::findOrFail($data['patient_id']);
        $consent = $request->boolean('voice_reminder_consent');
        $this->validateVoiceReminder($consent, $patient);

        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $data['doctor_id'],
            'created_by' => $request->user()->id,
            'scheduled_at' => Carbon::createFromFormat('Y-m-d\TH:i', $data['scheduled_at'], config('app.timezone')),
            'reason' => $data['reason'] ?? null,
            'status' => 'scheduled',
            'voice_reminder_consent' => $consent,
            'reminder_status' => $consent ? 'pending' : null,
        ]);

        return redirect()->route('appointments.index')->with('success', 'Le rendez-vous a été créé.');
    }

    public function edit(Appointment $appointment): View
    {
        $appointment->load('patient:id,first_name,last_name,patient_number');
        $doctors = User::query()->where('role', 'doctor')->orderBy('name')->get(['id', 'name']);

        return view('appointments.edit', compact('appointment', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'doctor')],
            'scheduled_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:now'],
            'reason' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(Appointment::STATUSES)],
            'voice_reminder_consent' => ['sometimes', 'boolean'],
            ]);

        $consent = $data['status'] === 'scheduled' && $request->boolean('voice_reminder_consent');

        $this->validateVoiceReminder($consent, $appointment->patient);
        $newScheduledAt = Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $data['scheduled_at'],
            config('app.timezone'),
        );
        $reminderNeedsReset = $appointment->status !== 'scheduled'
            || ! $appointment->voice_reminder_consent
            || ! $appointment->scheduled_at->equalTo($newScheduledAt);

        $reminderStatus = match (true) {
            $data['status'] !== 'scheduled' && $appointment->reminder_status !== 'sent' => 'cancelled',
            ! $consent && $appointment->reminder_status !== 'sent' => null,
            $consent && $reminderNeedsReset => 'pending',
            default => $appointment->reminder_status,
        };

        $appointment->update([
            'doctor_id' => $data['doctor_id'],
            'scheduled_at' => $newScheduledAt,
            'reason' => $data['reason'] ?? null,
            'status' => $data['status'],
            'voice_reminder_consent' => $consent,
            'reminder_status' => $reminderStatus,
        ]);

        return redirect()->route('appointments.index')->with('success', 'Le rendez-vous a été mis à jour.');
    }

    public function cancel(Appointment $appointment): RedirectResponse
    {
        $appointment->update([
            'status' => 'cancelled',
            'voice_reminder_consent' => false,
            'reminder_status' => $appointment->reminder_status === 'sent' ? 'sent' : 'cancelled',
        ]);

        return redirect()->route('appointments.index')->with('success', 'Le rendez-vous a été annulé.');
    }

    public function retryReminder(Appointment $appointment): RedirectResponse
    {
        abort_unless(
            $appointment->status === 'scheduled'
                && $appointment->voice_reminder_consent
                && $appointment->reminder_status === 'failed'
                && $appointment->scheduled_at->isFuture(),
            404,
        );

        $this->validateVoiceReminder(true, $appointment->patient);
        $appointment->update(['reminder_status' => 'pending']);

        return redirect()->route('appointments.index')->with('success', 'Le rappel vocal a été reprogrammé.');
    }

    private function validateVoiceReminder(bool $consent, Patient $patient): void
    {
        if (! $consent) {
            return;
        }

        if (! config('services.twilio.configured')) {
            throw ValidationException::withMessages([
                'voice_reminder_consent' => 'Les appels vocaux ne sont pas configurés. Ajoutez les identifiants Twilio avant d’activer un rappel.',
            ]);
        }

        if (! preg_match('/^\+[1-9]\d{7,14}$/', (string) $patient->phone)) {
            throw ValidationException::withMessages([
                'voice_reminder_consent' => 'Le patient doit avoir un numéro au format international, par exemple +33123456789.',
            ]);
        }
    }
}
