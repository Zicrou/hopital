<?php

use App\Models\Consultation;
use App\Models\ConsultationRevision;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

function createConsultationTestPatient(): Patient
{
    return Patient::create([
        'patient_number' => 'PAT-'.fake()->unique()->numerify('########'),
        'first_name' => 'Awa',
        'last_name' => 'Diop',
        'date_of_birth' => '1990-04-15',
    ]);
}

it('stores all prescription lines with the consultation', function () {
    $patient = createConsultationTestPatient();
    $doctor = User::factory()->create();

    $response = $this->actingAs($doctor)->post(route('consultations.store', $patient), [
        'observation' => 'Consultation de suivi',
        'prescriptions' => [
            ['label' => 'Médicament A', 'quantity' => '2'],
            ['label' => 'Médicament B', 'quantity' => '1'],
        ],
    ]);

    $response->assertRedirect(route('patients.show', $patient, absolute: false));
    $consultation = Consultation::query()->with('prescriptions')->firstOrFail();

    expect($consultation->prescriptions)->toHaveCount(2);
    $this->assertDatabaseHas('prescriptions', [
        'consultation_id' => $consultation->id,
        'label' => 'Médicament A',
        'quantity' => 2,
    ]);
    $this->assertDatabaseHas('prescriptions', [
        'consultation_id' => $consultation->id,
        'label' => 'Médicament B',
        'quantity' => 1,
    ]);

    $history = $this->get(route('patients.show', $patient, absolute: false));

    $history->assertOk();
    $history->assertSee('Médicament A · 2');
    $history->assertSee('Médicament B · 1');
});

it('rejects a prescription with a non-positive quantity without creating the consultation', function () {
    $patient = createConsultationTestPatient();
    $doctor = User::factory()->create();

    $response = $this->actingAs($doctor)->post(route('consultations.store', $patient), [
        'observation' => 'Consultation de suivi',
        'prescriptions' => [
            ['label' => 'Médicament A', 'quantity' => '0'],
        ],
    ]);

    $response->assertInvalid(['prescriptions.0.quantity']);
    $this->assertDatabaseCount('consultations', 0);
    $this->assertDatabaseCount('prescriptions', 0);
});

it('creates a consultation without prescription lines', function () {
    $patient = createConsultationTestPatient();
    $doctor = User::factory()->create();

    $response = $this->actingAs($doctor)->post(route('consultations.store', $patient), [
        'observation' => 'Consultation sans prescription',
    ]);

    $response->assertRedirect(route('patients.show', $patient, absolute: false));
    $this->assertDatabaseCount('consultations', 1);
    $this->assertDatabaseCount('prescriptions', 0);
});

it('renders the add-prescription control on the consultation form', function () {
    $patient = createConsultationTestPatient();
    $doctor = User::factory()->create();

    $response = $this->actingAs($doctor)->get(route('consultations.create', $patient));

    $response->assertOk();
    $response->assertSee('Ajouter une ligne de prescription');
    $response->assertSee('Libellé');
    $response->assertSee('Nombre');
});

it('requires authentication to create a consultation', function () {
    $patient = createConsultationTestPatient();

    $response = $this->post(route('consultations.store', $patient), [
        'observation' => 'Consultation de suivi',
    ]);

    $response->assertRedirect(route('login', absolute: false));
});

it('records corrected prescription lines as a revision without changing the original', function () {
    $patient = createConsultationTestPatient();
    $doctor = User::factory()->create();
    $consultation = $patient->consultations()->create([
        'doctor_id' => $doctor->id,
        'observation' => 'Observation initiale',
    ]);
    $consultation->prescriptions()->createMany([
        ['label' => 'Médicament A', 'quantity' => 1],
    ]);

    $form = $this->actingAs($doctor)->get(route('consultations.corrections.create', $consultation));

    $form->assertOk();
    $form->assertSee('Médicament A');

    $response = $this->post(route('consultations.corrections.store', $consultation), [
        'observation' => 'Observation corrigée',
        'reason' => 'Correction de prescription',
        'prescriptions' => [
            ['label' => 'Médicament B', 'quantity' => '3'],
        ],
    ]);

    $response->assertRedirect(route('patients.show', $patient, absolute: false));
    $revision = ConsultationRevision::query()->firstOrFail();

    expect($revision->prescriptions_snapshot)->toBe([
        ['label' => 'Médicament B', 'quantity' => 3],
    ]);
    expect($consultation->fresh()->prescriptions->pluck('label')->all())->toBe(['Médicament A']);
    expect($consultation->fresh()->current_prescriptions)->toBe([
        ['label' => 'Médicament B', 'quantity' => 3],
    ]);

    $history = $this->get(route('patients.show', $patient, absolute: false));

    $history->assertOk();
    $history->assertSee('Médicament A · 1');
    $history->assertSee('Médicament B · 3');
});

it('records an empty prescription snapshot when a correction removes all lines', function () {
    $patient = createConsultationTestPatient();
    $doctor = User::factory()->create();
    $consultation = $patient->consultations()->create([
        'doctor_id' => $doctor->id,
        'observation' => 'Observation initiale',
    ]);
    $consultation->prescriptions()->createMany([
        ['label' => 'Médicament A', 'quantity' => 1],
    ]);

    $response = $this->actingAs($doctor)->post(route('consultations.corrections.store', $consultation), [
        'observation' => 'Observation corrigée',
        'reason' => 'Suppression de la prescription',
    ]);

    $response->assertRedirect(route('patients.show', $patient, absolute: false));
    $revision = ConsultationRevision::query()->firstOrFail();

    expect($revision->prescriptions_snapshot)->toBe([]);
    expect($consultation->fresh()->current_prescriptions)->toBe([]);
    expect($consultation->fresh()->prescriptions)->toHaveCount(1);
});

it('rejects correction prescription lines with non-positive quantities', function () {
    $patient = createConsultationTestPatient();
    $doctor = User::factory()->create();
    $consultation = $patient->consultations()->create([
        'doctor_id' => $doctor->id,
        'observation' => 'Observation initiale',
    ]);

    $response = $this->actingAs($doctor)->post(route('consultations.corrections.store', $consultation), [
        'observation' => 'Observation corrigée',
        'reason' => 'Correction',
        'prescriptions' => [
            ['label' => 'Médicament A', 'quantity' => '0'],
        ],
    ]);

    $response->assertInvalid(['prescriptions.0.quantity']);
    $this->assertDatabaseCount('consultation_revisions', 0);
});

it('removes the legacy free-text prescription columns', function () {
    expect(Schema::hasColumn('consultations', 'prescription'))->toBeFalse();
    expect(Schema::hasColumn('consultation_revisions', 'prescription'))->toBeFalse();
});
