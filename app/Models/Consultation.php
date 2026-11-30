<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = ['patient_id', 'doctor_id', 'observation', 'prescription'];

    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(User::class, 'doctor_id'); }
    public function revisions() { return $this->hasMany(ConsultationRevision::class)->orderBy('revision_number'); }

    public function getCurrentObservationAttribute(): string { $last = $this->revisions->last(); return $last ? $last->observation : $this->observation; }
    public function getCurrentPrescriptionAttribute(): ?string { $last = $this->revisions->last(); return $last ? $last->prescription : $this->prescription; }
}
