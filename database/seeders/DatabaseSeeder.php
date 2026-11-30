<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Models\Consultation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $doctor = User::firstOrCreate(['email' => 'dr.ndiaye@hopital.test'], ['name' => 'Dr Aïssatou Ndiaye', 'role' => 'doctor', 'password' => Hash::make('demo1234!')]);
        $doctor2 = User::firstOrCreate(['email' => 'dr.ba@hopital.test'], ['name' => 'Dr Ibrahima Ba', 'role' => 'doctor', 'password' => Hash::make('demo1234!')]);
        $patient = Patient::firstOrCreate(['patient_number' => 'PAT-001248'], ['first_name' => 'Mariam', 'last_name' => 'Diallo', 'date_of_birth' => '1987-04-12', 'phone' => '+221 77 555 12 34', 'email' => 'mariam.exemple@example.test', 'address' => 'Dakar, Sénégal']);
        Consultation::firstOrCreate(['patient_id' => $patient->id, 'doctor_id' => $doctor->id], ['observation' => 'Exemple fictif : consultation initiale. Observation à saisir par le médecin.', 'prescription' => 'Exemple fictif : prescription à saisir par le médecin.']);
        Consultation::firstOrCreate(['patient_id' => $patient->id, 'doctor_id' => $doctor2->id], ['observation' => 'Exemple fictif : visite de suivi. Note saisie par un second médecin.', 'prescription' => null]);
    }
}
