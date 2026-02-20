@extends('layouts.app')

@section('titlePage', 'Modifier un véhicule')

@section('content')
<div class="container">

    <h2 class="mb-4">Modifier un véhicule</h2>

    <form action="{{ route('vehicule.update', $vehicule->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Numéro plaque</label>
                <input type="text" name="numero_plaque"
                       value="{{ $vehicule->numero_plaque }}"
                       class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Marque</label>
                <input type="text" name="marque"
                       value="{{ $vehicule->marque }}"
                       class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Modèle</label>
                <input type="text" name="modele"
                       value="{{ $vehicule->modele }}"
                       class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Couleur</label>
                <input type="text" name="couleur"
                       value="{{ $vehicule->couleur }}"
                       class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Prix / jour</label>
                <input type="number" name="prix_journalier"
                       value="{{ $vehicule->prix_journalier }}"
                       class="form-control">
            </div>

        </div>

        <div class="mt-4">
            <button class="btn btn-success">
                💾 Enregistrer
            </button>

            <a href="{{ route('vehicule.index') }}"
               class="btn btn-secondary ms-2">
                ↩ Retour
            </a>
        </div>

    </form>
</div>
@endsection
