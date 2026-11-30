<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = ['patient_number', 'first_name', 'last_name', 'date_of_birth', 'phone', 'email', 'address'];

    protected function casts(): array { return ['date_of_birth' => 'date']; }

    public function consultations() { return $this->hasMany(Consultation::class)->latest(); }
}
