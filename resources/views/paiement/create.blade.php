@extends('layouts.app')

@section('titlePage', 'Paiement de la location')

@section('content')

<div class="container">

    <h2 class="mb-4">
        <i class="bi bi-credit-card"></i>
        Paiement de la location
    </h2>

    {{-- MESSAGE ERREUR --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFOS LOCATION --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">
            Détails de la location
        </div>
        <div class="card-body">
            <p><strong>Client :</strong>
                {{ $location->client->nom }} {{ $location->client->prenom }}
            </p>

            <p><strong>Véhicule :</strong>
                {{ $location->vehicule->numero_plaque }}
                - {{ $location->vehicule->marque }}
                {{ $location->vehicule->modele }}
            </p>

            <p><strong>Période :</strong>
                du {{ $location->date_debut }}
                au {{ $location->date_fin }}
            </p>

            <p class="fs-5">
                <strong>Montant total :</strong>
                <span class="text-success fw-bold">
                    {{ number_format($location->prix_location, 0, ',', ' ') }} FCFA
                </span>
            </p>
        </div>
    </div>

    {{-- FORMULAIRE DE PAIEMENT --}}
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Formulaire de paiement
        </div>

        <div class="card-body">

            <form action="{{ route('paiement.store') }}" method="POST">
                @csrf

                {{-- ID LOCATION --}}
                <input type="hidden" name="location_id" value="{{ $location->id }}">

                {{-- MONTANT --}}
                <div class="mb-3">
                    <label class="form-label">Montant à payer (FCFA)</label>
                    <input type="number"
                           name="montant"
                           class="form-control"
                           value="{{ $location->prix_location }}"
                           readonly>
                </div>

                {{-- METHODE DE PAIEMENT --}}
                <div class="mb-3">
                    <label class="form-label">Méthode de paiement</label>
                    <select name="methode" class="form-select" required>
                        <option value="">Choisir une méthode</option>
                        <option value="cash">💵 Espèces</option>
                        <option value="wave">📱 Wave</option>
                        <option value="orange_money">📲 Orange Money</option>
                    </select>
                </div>

                {{-- BOUTONS --}}
                <div class="d-flex gap-2">
                    <button class="btn btn-success">
                        <i class="bi bi-check-circle"></i>
                        Valider le paiement
                    </button>

                    <a href="{{ route('location.index') }}"
                       class="btn btn-secondary">
                        Retour
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection