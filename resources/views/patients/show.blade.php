@extends('layouts.clinic')
@section('title', $patient->first_name.' '.$patient->last_name.' — Dossier patient')
@section('crumb', 'Fiche patient')
@section('content')
<div class="heading">
    <div>
        <div class="eyebrow">Dossier patient · {{ $patient->patient_number }}</div>
            <h1>{{ $patient->first_name }} {{ $patient->last_name }}</h1>
            <p class="sub">Fiche partagée · {{ $patient->consultations->count() }} consultation(s)</p>
        </div>
        <a class="btn" href="{{ route('consultations.create', $patient) }}">＋ Nouvelle consultation</a>
    </div>
<div class="card">
    <div class="patient-head">
        <div class="patient-avatar">{{ mb_substr($patient->first_name, 0, 1).mb_substr($patient->last_name, 0, 1) }}</div>
        <div>
            <p class="patient-name">{{ $patient->first_name }} {{ $patient->last_name }}</p>
            <span class="tag">Dossier actif</span> <span class="meta">N° {{ $patient->patient_number }}</span>
        </div>
    </div>
    <div class="grid three" style="margin-top:23px">
        <div>
            <div class="field-label">Date de naissance</div>
            <div class="field-value">{{ $patient->date_of_birth->format('d/m/Y') }} <span class="muted">({{ $patient->date_of_birth->age }} ans)</span>
        </div>
    </div>
    <div>
        <div class="field-label">Téléphone</div>
        <div class="field-value">{{ $patient->phone ?: 'Non renseigné' }}</div>
    </div>
    <div>
        <div class="field-label">Courriel</div>
        <div class="field-value">{{ $patient->email ?: 'Non renseigné' }}</div>
    </div>
</div>
    @if($patient->address)
        <div style="margin-top:16px">
            <div class="field-label">Adresse</div>
            <div class="field-value">{{ $patient->address }}</div>
        </div>
    @endif
</div>
<div class="heading" style="margin:30px 0 17px">
    <div>
        <div class="eyebrow">Agenda</div>
        <h2 style="font-size:21px;margin:4px 0">Rendez-vous</h2>
    </div>
    <a class="btn" href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}">＋ Planifier un rendez-vous</a>
</div>
<div class="card">
    @forelse($patient->appointments->sortByDesc('scheduled_at') as $appointment)
        <div class="visit-top">
            <div>
                <strong>{{ $appointment->scheduled_at->format('d/m/Y à H:i') }}</strong>
                <div class="meta">Dr {{ $appointment->doctor->name }} · {{ $appointment->reason ?: 'Motif non renseigné' }}</div>
                <div class="meta">
                    Rappel vocal :
                    @if($appointment->reminder_status === 'sent')
                        Appel effectué le {{ $appointment->reminder_sent_at?->format('d/m/Y à H:i') }}
                    @elseif($appointment->reminder_status)
                        {{ ['pending' => 'En attente', 'queued' => 'Appel en file', 'failed' => 'Échec de l’appel', 'cancelled' => 'Rappel annulé', 'skipped' => 'Rappel ignoré'][$appointment->reminder_status] ?? 'À programmer' }}
                    @else
                        Aucun rappel demandé
                    @endif
                </div>
            </div>
            <div class="actions">
                <span class="status {{ $appointment->status }}">{{ ['scheduled' => 'Programmé', 'completed' => 'Terminé', 'cancelled' => 'Annulé'][$appointment->status] }}</span>
                <a class="btn secondary small" href="{{ route('appointments.edit', $appointment) }}">Modifier</a>
            </div>
        </div>
    @empty
        <p class="muted">Aucun rendez-vous planifié pour ce patient.</p>
    @endforelse
</div>
<div class="heading" style="margin:30px 0 17px">
    <div>
        <div class="eyebrow">Suivi médical</div>
        <h2 style="font-size:21px;margin:4px 0">Historique des consultations</h2>
    </div>
</div>
<div class="timeline">
@forelse($patient->consultations as $consultation)
    <article class="visit">
        <div class="visit-card">
        <div class="visit-top">
            <div>
                <div class="doctor">{{ $consultation->doctor->name }}</div><div class="meta">Consultation · {{ $consultation->created_at->format('d/m/Y à H:i') }}@if($consultation->revisions->isNotEmpty()) · {{ $consultation->revisions->count() }} correction(s) @endif</div></div><a class="btn secondary small" href="{{ route('consultations.corrections.create', $consultation) }}">Corriger</a></div>
        <div class="section-label">Observation actuelle</div><p class="bodycopy">{{ $consultation->current_observation }}</p>
        <div class="section-label">Prescription actuelle</div><p class="bodycopy">{{ $consultation->current_prescription ?: 'Aucune prescription renseignée.' }}</p>
        @if($consultation->revisions->isNotEmpty())
            <div class="correction"><strong>Historique des versions</strong>
                <p>
                    <b>Version initiale</b> — {{ $consultation->doctor->name }}, {{ $consultation->created_at->format('d/m/Y à H:i') }}<br>
                    <span class="muted">Observation :</span> {{ $consultation->observation }}<br>
                    <span class="muted">Prescription :</span> {{ $consultation->prescription ?: 'Aucune' }}</p>
                @foreach($consultation->revisions as $revision)<p><b>Correction {{ $revision->revision_number }}</b> — {{ $revision->editor->name }}, {{ $revision->created_at->format('d/m/Y à H:i') }}<br>
                    <span class="muted">Motif :</span> {{ $revision->reason }}<br>
                    <span class="muted">Observation :</span> {{ $revision->observation }}<br>
                    <span class="muted">Prescription :</span> {{ $revision->prescription ?: 'Aucune' }}
                </p>
            @endforeach
            </div>
        @endif
    </div></article>
@empty
    <div class="card muted">Aucune consultation pour le moment. Utilisez « Nouvelle consultation » pour ajouter la première entrée.</div>
@endforelse
</div>
<p class="footer-note">Chaque consultation et correction est attribuée au compte connecté et horodatée par l’application.</p>
@endsection
