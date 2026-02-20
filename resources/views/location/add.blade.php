@extends('layouts.app')

@section('titlePage', 'Ajouter une location')

@section('content')

<h2 class="mb-4">Ajouter une location</h2>

{{-- 🔴 MESSAGE GENERAL ERREUR --}}
@if($errors->any())
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ route('location.store') }}" method="POST">
    @csrf

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Date de début</label>
            <input type="date"
                   name="date_debut"
                   value="{{ old('date_debut') }}"
                   class="form-control @error('date_debut') is-invalid @enderror"
                   required>

            @error('date_debut')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Date de fin</label>
            <input type="date"
                   name="date_fin"
                   value="{{ old('date_fin') }}"
                   class="form-control @error('date_fin') is-invalid @enderror"
                   required>

            @error('date_fin')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Client</label>
            <select class="form-select @error('client_id') is-invalid @enderror"
                    name="client_id"
                    required>

                <option value="">Choisir un client</option>

                @foreach($clients as $item)
                    <option value="{{ $item->id }}"
                        {{ old('client_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nom }} {{ $item->prenom }}
                    </option>
                @endforeach

            </select>

            @error('client_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Véhicule</label>
            <select class="form-select @error('vehicule_id') is-invalid @enderror"
                    name="vehicule_id"
                    required>

                <option value="">Choisir un véhicule</option>

                @foreach($vehicules as $item)
                    <option value="{{ $item->id }}"
                        {{ old('vehicule_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->numero_plaque }} - {{ $item->marque }}
                        ({{ number_format($item->prix_journalier, 0, ',', ' ') }} FCFA / jour)
                    </option>
                @endforeach

            </select>

            {{-- 🔴 MESSAGE SPÉCIFIQUE SI DÉJÀ LOUÉ --}}
            @error('vehicule_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    <div class="mt-4">
        <button class="btn btn-success">
            <i class="bi bi-check-circle"></i> Ajouter la location
        </button>

        <a href="{{ route('location.index') }}" class="btn btn-secondary ms-2">
            Retour
        </a>
    </div>

</form>

@endsection