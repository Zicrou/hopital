<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationRevision extends Model
{
    protected $fillable = [
        'consultation_id',
        'corrected_by',
        'revision_number',
        'observation',
        'prescriptions_snapshot',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'prescriptions_snapshot' => 'array',
        ];
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'corrected_by');
    }
}
