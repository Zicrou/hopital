@extends('layouts.clinic')
@section('title', 'Nouveau patient — Clinique')
@section('crumb', 'Nouveau patient')
@section('content')
<div class="heading"><div><div class="eyebrow">Dossier patient</div><h1>Créer une fiche</h1><p class="sub">Les informations administratives restent visibles sur la fiche.</p></div><a class="btn secondary" href="{{ route('patients.index') }}">← Retour aux patients</a></div>
<form class="card" method="POST" action="{{ route('patients.store') }}">@csrf
<div class="grid two"><div class="form-row"><label for="first_name">Prénom *</label><input class="input" id="first_name" name="first_name" value="{{ old('first_name') }}" required>@error('first_name')<div class="error">{{ $message }}</div>@enderror</div><div class="form-row"><label for="last_name">Nom *</label><input class="input" id="last_name" name="last_name" value="{{ old('last_name') }}" required>@error('last_name')<div class="error">{{ $message }}</div>@enderror</div></div>
<div class="grid two"><div class="form-row"><label for="date_of_birth">Date de naissance *</label><input class="input" type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required>@error('date_of_birth')<div class="error">{{ $message }}</div>@enderror</div><div class="form-row"><label for="phone">Téléphone</label><input class="input" id="phone" name="phone" value="{{ old('phone') }}"></div></div>
<div class="grid two"><div class="form-row"><label for="email">Courriel</label><input class="input" type="email" id="email" name="email" value="{{ old('email') }}"></div><div class="form-row"><label for="address">Adresse</label><input class="input" id="address" name="address" value="{{ old('address') }}"></div></div>
<button class="btn">Créer la fiche patient</button></form>
@endsection
