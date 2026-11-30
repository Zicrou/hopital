<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationRevision extends Model
{
    protected $fillable = ['consultation_id', 'corrected_by', 'revision_number', 'observation', 'prescription', 'reason'];

    public function consultation() { return $this->belongsTo(Consultation::class); }
    public function editor() { return $this->belongsTo(User::class, 'corrected_by'); }
}
