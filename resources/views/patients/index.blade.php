@extends('layouts.clinic')
@section('title', 'Patients — Clinique')
@section('content')
    <div class="heading">
        <div>
            <div class="eyebrow">Espace de soins</div>
            <h1>Patients</h1><p class="sub">Retrouvez les dossiers et leur historique de consultations.</p>
        </div>
        <a class="btn" href="{{ route('patients.create') }}">＋ Nouveau patient</a>
    </div>
    <div class="card">
        <form class="toolbar" method="GET" action="{{ route('patients.index') }}">
            <input class="input" type="search" name="q" value="{{ $search }}" placeholder="Nom ou numéro de dossier">
            <button class="btn secondary">Rechercher</button>
        </form>
    <table class="table">
        <thead>
            <tr>
                <th>Patient</th>
                <th>Numéro de dossier</th>
                <th>Date de naissance</th>
                <th>Consultations</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patients as $patient)
                <tr>
                    <td>
                        <a class="patient-link" href="{{ route('patients.show', $patient) }}">{{ $patient->first_name }} {{ $patient->last_name }}</a>
                    </td>
                    <td>{{ $patient->patient_number }}</td>
                    <td>{{ $patient->date_of_birth->format('d/m/Y') }}</td>
                    <td>{{ $patient->consultations_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="muted">Aucun patient trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $patients->links() }}</div>
    </div>
@endsection
