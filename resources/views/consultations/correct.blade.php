@extends('layouts.clinic')
@section('title', 'Corriger une consultation — Clinique')
@section('crumb', 'Correction')
@section('content')
<div class="heading"><div><div class="eyebrow">Trace de correction</div><h1>Corriger une consultation</h1><p class="sub">La version d’origine restera conservée dans l’historique.</p></div><a class="btn secondary" href="{{ route('patients.show', $consultation->patient) }}">← Retour à la fiche</a></div>
<div class="card">
    <div class="field-label">Version actuellement affichée</div>
    <p class="bodycopy">{{ $consultation->current_observation }}</p>
    <div class="section-label">Prescriptions actuelles</div>
    @if($consultation->current_prescriptions !== [])
        <ul class="bodycopy">
            @foreach($consultation->current_prescriptions as $prescription)
                <li>{{ $prescription['label'] }} · {{ $prescription['quantity'] }}</li>
            @endforeach
        </ul>
    @else
        <p class="bodycopy">Aucune prescription.</p>
    @endif
</div>
<form class="card" method="POST" action="{{ route('consultations.corrections.store', $consultation) }}">@csrf
<div class="form-row"><label for="observation">Observation corrigée *</label><textarea id="observation" name="observation" required>{{ old('observation', $consultation->current_observation) }}</textarea>@error('observation')<div class="error">{{ $message }}</div>@enderror</div>
@include('consultations._prescription-fields', ['prescriptionRows' => $prescriptionRows])
<div class="form-row"><label for="reason">Motif de la correction *</label><input class="input" id="reason" name="reason" value="{{ old('reason') }}" required maxlength="500" placeholder="Ex. erreur de transcription"><div class="help">Le motif, votre compte et l’heure seront enregistrés avec cette nouvelle version.</div>@error('reason')<div class="error">{{ $message }}</div>@enderror</div>
<button class="btn">Enregistrer la correction</button></form>
@endsection
