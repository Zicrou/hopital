@extends('layouts.clinic')
@section('title', 'Rendez-vous — Clinique')
@section('crumb', 'Rendez-vous')
@section('content')
    <div class="heading">
        <div>
            <div class="eyebrow">Agenda</div>
            <h1>Rendez-vous</h1>
            <p class="sub">Planifiez les consultations et suivez les rappels téléphoniques.</p>
        </div>
        <a class="btn" href="{{ route('appointments.create') }}">＋ Nouveau rendez-vous</a>
    </div>
    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date et heure</th>
                        <th>Patient</th>
                        <th>Médecin</th>
                        <th>Statut</th>
                        <th>Rappel vocal</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->scheduled_at->format('d/m/Y à H:i') }}</td>
                            <td>
                                <a class="patient-link" href="{{ route('patients.show', $appointment->patient) }}">
                                    {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
                                </a>
                            </td>
                            <td>Dr {{ $appointment->doctor->name }}</td>
                            <td><span class="status {{ $appointment->status }}">{{ ['scheduled' => 'Programmé', 'completed' => 'Terminé', 'cancelled' => 'Annulé'][$appointment->status] }}</span></td>
                            <td>
                                @if($appointment->reminder_status === 'sent')
                                    <span class="status sent">Appel effectué</span>
                                @elseif($appointment->reminder_status)
                                    <span class="status {{ $appointment->reminder_status }}">{{ ['pending' => 'En attente', 'queued' => 'En file', 'failed' => 'Échec', 'cancelled' => 'Annulé', 'skipped' => 'Ignoré'][$appointment->reminder_status] ?? $appointment->reminder_status }}</span>
                                @else
                                    <span class="muted">Non demandé</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn secondary small" href="{{ route('appointments.edit', $appointment) }}">Modifier</a>
                                    @if($appointment->reminder_status === 'failed' && $appointment->voice_reminder_consent && $appointment->status === 'scheduled' && $appointment->scheduled_at->isFuture())
                                        <form class="inline-form" method="POST" action="{{ route('appointments.retry-reminder', $appointment) }}">
                                            @csrf
                                            <button class="btn secondary small" type="submit">Reprogrammer l’appel</button>
                                        </form>
                                    @endif
                                    @if($appointment->status === 'scheduled')
                                        <form class="inline-form" method="POST" action="{{ route('appointments.cancel', $appointment) }}">
                                            @csrf
                                            <button class="btn secondary small" type="submit">Annuler</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">Aucun rendez-vous pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $appointments->links() }}</div>
    </div>
@endsection
