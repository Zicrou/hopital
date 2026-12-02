@extends('layouts.clinic')
@section('title', 'Modifier le rendez-vous — Clinique')
@section('crumb', 'Modifier le rendez-vous')
@section('content')
    <div class="heading">
        <div>
            <div class="eyebrow">Agenda</div>
            <h1>Modifier le rendez-vous</h1>
            <p class="sub">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }} · {{ $appointment->scheduled_at->format('d/m/Y à H:i') }}</p>
        </div>
        <a class="btn secondary" href="{{ route('appointments.index') }}">← Retour à l’agenda</a>
    </div>
    @include('appointments._form', ['action' => route('appointments.update', $appointment), 'method' => 'PUT'])
@endsection
