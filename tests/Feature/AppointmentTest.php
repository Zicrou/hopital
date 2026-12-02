<?php

use App\Jobs\SendAppointmentVoiceReminder;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

function createAppointmentPatient(array $attributes = []): Patient
{
    return Patient::create($attributes + [
        'patient_number' => 'PAT-'.strtoupper(fake()->unique()->bothify('????####')),
        'first_name' => 'Amadou',
        'last_name' => 'Diallo',
        'date_of_birth' => '1985-06-15',
        'phone' => '+33123456789',
    ]);
}

function createAppointmentForTest(array $attributes = []): Appointment
{
    $patient = createAppointmentPatient();
    $doctor = User::factory()->create();

    return Appointment::create($attributes + [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'created_by' => $doctor->id,
        'scheduled_at' => now()->addHours(20),
        'status' => 'scheduled',
        'voice_reminder_consent' => true,
        'reminder_status' => 'pending',
    ]);
}

it('creates an appointment and records consent for a voice reminder', function () {
    $this->travelTo(Carbon::parse('2026-12-02 10:00:00'));
    config(['services.twilio.configured' => true]);
    $patient = createAppointmentPatient();
    $doctor = User::factory()->create();
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('appointments.store'), [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => '2026-12-03T10:00',
        'reason' => 'Consultation de suivi',
        'voice_reminder_consent' => '1',
    ]);

    $response->assertRedirect(route('appointments.index', absolute: false));
    $response->assertSessionHas('success');
    $this->assertDatabaseHas('appointments', [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'created_by' => $user->id,
        'status' => 'scheduled',
        'voice_reminder_consent' => true,
        'reminder_status' => 'pending',
    ]);
});

it('rejects a voice reminder when Twilio is not configured', function () {
    config(['services.twilio.configured' => false]);
    $patient = createAppointmentPatient();
    $doctor = User::factory()->create();

    $response = $this->actingAs(User::factory()->create())->post(route('appointments.store'), [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now()->addDay()->format('Y-m-d\TH:i'),
        'voice_reminder_consent' => '1',
    ]);

    $response->assertInvalid([
        'voice_reminder_consent' => 'Les appels vocaux ne sont pas configurés.',
    ]);
    $this->assertDatabaseCount('appointments', 0);
});

it('rejects a voice reminder when the patient number is not international', function () {
    config(['services.twilio.configured' => true]);
    $patient = createAppointmentPatient(['phone' => '0123456789']);
    $doctor = User::factory()->create();

    $response = $this->actingAs(User::factory()->create())->post(route('appointments.store'), [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'scheduled_at' => now()->addDay()->format('Y-m-d\TH:i'),
        'voice_reminder_consent' => '1',
    ]);

    $response->assertInvalid([
        'voice_reminder_consent' => 'Le patient doit avoir un numéro au format international, par exemple +33123456789.',
    ]);
    $this->assertDatabaseCount('appointments', 0);
});

it('cancels a scheduled appointment and prevents its reminder', function () {
    $appointment = createAppointmentForTest();

    $response = $this->actingAs(User::factory()->create())
        ->post(route('appointments.cancel', $appointment));

    $response->assertRedirect(route('appointments.index', absolute: false));
    $appointment->refresh();
    expect($appointment->status)->toBe('cancelled');
    expect($appointment->voice_reminder_consent)->toBeFalse();
    expect($appointment->reminder_status)->toBe('cancelled');
});

it('requeues the reminder when a consented appointment is rescheduled', function () {
    $this->travelTo(Carbon::parse('2026-12-02 10:00:00'));
    config(['services.twilio.configured' => true]);
    $appointment = createAppointmentForTest([
        'scheduled_at' => now()->addHours(20),
        'reminder_status' => 'sent',
        'reminder_sent_at' => now()->subDay(),
    ]);

    $response = $this->actingAs(User::factory()->create())->put(
        route('appointments.update', $appointment),
        [
            'doctor_id' => $appointment->doctor_id,
            'scheduled_at' => '2026-12-03T08:00',
            'reason' => 'Déplacé',
            'status' => 'scheduled',
            'voice_reminder_consent' => '1',
        ],
    );

    $response->assertRedirect(route('appointments.index', absolute: false));
    expect($appointment->fresh()->reminder_status)->toBe('pending');
    expect($appointment->fresh()->scheduled_at->format('Y-m-d H:i'))->toBe('2026-12-03 08:00');
});

it('queues reminders only for consented appointments due within 24 hours', function () {
    $this->travelTo(Carbon::parse('2026-12-02 10:00:00'));
    Queue::fake([SendAppointmentVoiceReminder::class]);
    $dueAppointment = createAppointmentForTest(['scheduled_at' => now()->addHours(20)]);
    $laterAppointment = createAppointmentForTest(['scheduled_at' => now()->addHours(30)]);
    $unconsentedAppointment = createAppointmentForTest([
        'scheduled_at' => now()->addHours(20),
        'voice_reminder_consent' => false,
        'reminder_status' => null,
    ]);

    $this->artisan('app:dispatch-appointment-voice-reminders')->assertSuccessful();

    Queue::assertPushed(
        SendAppointmentVoiceReminder::class,
        fn (SendAppointmentVoiceReminder $job) => $job->appointmentId === $dueAppointment->id,
    );
    expect($dueAppointment->fresh()->reminder_status)->toBe('queued');
    expect($laterAppointment->fresh()->reminder_status)->toBe('pending');
    expect($unconsentedAppointment->fresh()->reminder_status)->toBeNull();
});

it('sends the Twilio voice call and marks the reminder sent', function () {
    $this->travelTo(Carbon::parse('2026-12-02 10:00:00'));
    config([
        'services.twilio.configured' => true,
        'services.twilio.account_sid' => 'AC123',
        'services.twilio.auth_token' => 'test-token',
        'services.twilio.from_number' => '+15005550006',
    ]);
    Http::preventStrayRequests();
    Http::fake([
        'api.twilio.com/2010-04-01/Accounts/AC123/Calls.json' => Http::response(['sid' => 'CA123'], 201),
    ]);
    $appointment = createAppointmentForTest([
        'scheduled_at' => now()->addDay(),
        'reminder_status' => 'queued',
    ]);

    (new SendAppointmentVoiceReminder($appointment->id))->handle();

    Http::assertSent(fn (Request $request) => $request->method() === 'POST'
        && $request->data()['To'] === '+33123456789'
        && $request->data()['From'] === '+15005550006'
        && str_contains($request->data()['Twiml'], 'language="fr-FR"')
        && str_contains($request->data()['Twiml'], '03/12/2026 à 10 heures 00'));
    expect($appointment->fresh()->reminder_status)->toBe('sent');
    expect($appointment->fresh()->reminder_sent_at)->not->toBeNull();
});

it('renders the appointment agenda and creation form', function () {
    $appointment = createAppointmentForTest();
    $user = User::factory()->create();

    $agenda = $this->actingAs($user)->get(route('appointments.index'));

    $agenda->assertOk();
    $agenda->assertSee('Amadou Diallo');
    $agenda->assertSee('Programmé');

    $form = $this->get(route('appointments.create'));

    $form->assertOk();
    $form->assertSee('Planifier un rendez-vous');
    $form->assertSee($appointment->patient->patient_number);
});

it('marks a failed Twilio request and does not hide the error', function () {
    config([
        'services.twilio.configured' => true,
        'services.twilio.account_sid' => 'AC123',
        'services.twilio.auth_token' => 'test-token',
        'services.twilio.from_number' => '+15005550006',
    ]);
    Http::preventStrayRequests();
    Http::fake([
        'api.twilio.com/2010-04-01/Accounts/AC123/Calls.json' => Http::response(['message' => 'Unavailable'], 503),
    ]);
    $appointment = createAppointmentForTest(['reminder_status' => 'queued']);

    expect(fn () => (new SendAppointmentVoiceReminder($appointment->id))->handle())
        ->toThrow(RequestException::class);

    expect($appointment->fresh()->reminder_status)->toBe('failed');
});

it('requires authentication to view the appointment agenda', function () {
    $response = $this->get(route('appointments.index'));

    $response->assertRedirect(route('login', absolute: false));
});
