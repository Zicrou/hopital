<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    protected $fillable = ['patient_id', 'doctor_id', 'observation'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function revisions()
    {
        return $this->hasMany(ConsultationRevision::class)->orderBy('revision_number');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function getCurrentObservationAttribute(): string
    {
        $last = $this->revisions->last();

        return $last ? $last->observation : $this->observation;
    }

    /**
     * @return array<int, array{label: string, quantity: int}>
     */
    public function getCurrentPrescriptionsAttribute(): array
    {
        $lastRevision = $this->revisions->last();

        if ($lastRevision?->prescriptions_snapshot !== null) {
            return $lastRevision->prescriptions_snapshot;
        }

        return $this->prescriptions
            ->map(fn (Prescription $prescription): array => [
                'label' => $prescription->label,
                'quantity' => $prescription->quantity,
            ])
            ->all();
    }
}
