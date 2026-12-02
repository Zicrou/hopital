<form class="card" method="POST" action="{{ $action }}">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif
    @if(isset($appointment))
        <div class="grid two">
            <div class="form-row">
                <label>Patient</label>
                <div class="field-value">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }} · {{ $appointment->patient->patient_number }}</div>
            </div>
            <div class="form-row">
                <label for="status">Statut *</label>
                <select class="input" id="status" name="status" required>
                    @foreach(['scheduled' => 'Programmé', 'completed' => 'Terminé', 'cancelled' => 'Annulé'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $appointment->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>
    @else
        <div class="form-row">
            <label for="patient_id">Patient *</label>
            <select class="input" id="patient_id" name="patient_id" required>
                <option value="">Choisir un patient</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" @selected((string) old('patient_id', $selectedPatientId) === (string) $patient->id)>
                        {{ $patient->last_name }} {{ $patient->first_name }} · {{ $patient->patient_number }}
                    </option>
                @endforeach
            </select>
            @error('patient_id')<div class="error">{{ $message }}</div>@enderror
            @if($patients->isEmpty())
                <p class="help">Créez d’abord une fiche patient pour planifier un rendez-vous.</p>
            @endif
        </div>
    @endif

    <div class="grid two">
        <div class="form-row">
            <label for="doctor_id">Médecin *</label>
            <select class="input" id="doctor_id" name="doctor_id" required>
                <option value="">Choisir un médecin</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected((string) old('doctor_id', $selectedDoctorId ?? $appointment->doctor_id ?? '') === (string) $doctor->id)>
                        Dr {{ $doctor->name }}
                    </option>
                @endforeach
            </select>
            @error('doctor_id')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-row">
            <label for="scheduled_at">Date et heure *</label>
            <input class="input" type="datetime-local" id="scheduled_at" name="scheduled_at"
                value="{{ old('scheduled_at', isset($appointment) ? $appointment->scheduled_at->format('Y-m-d\TH:i') : now()->addDay()->format('Y-m-d\TH:i')) }}" required>
            @error('scheduled_at')<div class="error">{{ $message }}</div>@enderror
            <div class="help">Fuseau horaire : {{ config('app.timezone') }}.</div>
        </div>
    </div>

    <div class="form-row">
        <label for="reason">Motif (facultatif)</label>
        <textarea class="input" id="reason" name="reason" rows="3">{{ old('reason', $appointment->reason ?? '') }}</textarea>
        @error('reason')<div class="error">{{ $message }}</div>@enderror
    </div>

    @if(!isset($appointment) || $appointment->status === 'scheduled')
        <div class="form-row">
            <label class="check-row" for="voice_reminder_consent">
                <input type="checkbox" id="voice_reminder_consent" name="voice_reminder_consent" value="1"
                    @checked(old('voice_reminder_consent', $appointment->voice_reminder_consent ?? false))>
                <span>Le patient consent à recevoir un appel vocal de rappel sur son numéro enregistré (24 h avant).</span>
            </label>
            @if(!config('services.twilio.configured'))
                <div class="help">Les appels sont indisponibles tant que les identifiants Twilio ne sont pas configurés.</div>
            @elseif(isset($appointment) && $appointment->patient->phone)
                <div class="help">Numéro utilisé : {{ $appointment->patient->phone }}. Il doit être au format international (+...).</div>
            @endif
            @error('voice_reminder_consent')<div class="error">{{ $message }}</div>@enderror
        </div>
    @endif

    @if($doctors->isEmpty())
        <div class="alert error-box">Aucun compte médecin n’est disponible pour recevoir ce rendez-vous.</div>
    @elseif(isset($patients) && $patients->isEmpty())
        <button class="btn" type="submit" disabled>Créer le rendez-vous</button>
    @else
        <button class="btn" type="submit">{{ isset($appointment) ? 'Enregistrer les modifications' : 'Créer le rendez-vous' }}</button>
    @endif
</form>
