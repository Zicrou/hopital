@extends('layouts.clinic')
@section('title', 'Nouvelle consultation — Clinique')
@section('crumb', 'Nouvelle consultation')
@section('content')
@php
    $prescriptionRows = old('prescriptions', []);
@endphp
<div class="heading">
    <div>
        <div class="eyebrow">Nouvelle entrée à l’historique</div>
        <h1>Consultation</h1>
        <p class="sub">Patient : <strong>{{ $patient->first_name }} {{ $patient->last_name }}</strong> · {{ $patient->patient_number }}</p>
    </div>
    <a class="btn secondary" href="{{ route('patients.show', $patient) }}">← Retour à la fiche</a>
</div>
<form class="card" method="POST" action="{{ route('consultations.store', $patient) }}">@csrf
<div class="alert">Médecin : <strong>{{ auth()->user()->name }}</strong>. La date, l’heure et l’auteur seront enregistrés automatiquement.</div>
<div class="form-row">
    <label for="observation">Observation *</label>
    <textarea id="observation" name="observation" required>{{ old('observation') }}</textarea>
    <div class="help">
        Décrivez l’examen et les éléments cliniques utiles.
    </div>
        @error('observation')
            <div class="error">{{ $message }}
            </div>
        @enderror
    </div>
@include('consultations._prescription-fields', ['prescriptionRows' => $prescriptionRows])
<button class="btn">Enregistrer la consultation</button>
</form>
@endsection
