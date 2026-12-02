@extends('layouts.clinic')
@section('title', 'Nouveau rendez-vous — Clinique')
@section('crumb', 'Nouveau rendez-vous')
@section('content')
    <div class="heading">
        <div>
            <div class="eyebrow">Agenda</div>
            <h1>Planifier un rendez-vous</h1>
            <p class="sub">Choisissez le patient, le médecin et l’horaire du rendez-vous.</p>
        </div>
        <a class="btn secondary" href="{{ route('appointments.index') }}">← Retour à l’agenda</a>
    </div>
    @include('appointments._form', ['action' => route('appointments.store'), 'method' => 'POST'])
@endsection
