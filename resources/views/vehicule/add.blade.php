@extends('layouts.app')

@section('titlePage')

 ajouter une vehicule

@endsection

@section('content')

<div class="container">

 @if(session('status'))
    <div class="alert alert.sucess">
        {{session('status')}}

        @endif
    </div>


    <h2>Ajouter un vehicule</h2>

    <form action="{{route('vehicule.store')}}"  method="POST"
      enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
    <label class="form-label">Image du véhicule</label>
    <input type="file" name="image" class="form-control">
</div>


        <div class="mb-2">
            <label for="numero_plaque" class="form-label">Numero_plaque</label>
            <input type="text" name="numero_plaque" class="form-control @error('numero_plaque') is-invalid @enderror" id="nomero_plaque" placeholder="Numero de la plaque">
        </div>

        <div class="mb-3">
            <label for="marque" class="form-label">Marque</label>
            <input type="text" name="marque" class="form-control @error('marque') is-invalid @enderror" id="marque" placeholder="marque du vehicule">
        </div>

        <div class="mb-3">
            <label for="modele" class="form-label">Modele de vehicule</label>
            <input type="text" name="modele" class="form-control @error('modele') is-invalid @enderror" id="modele" placeholder="Modele du vehicule">
        </div>

        <div class="mb-3">
            <label for="couleur" class="form-label">Couleur du vehicule</label>
            <input type="text" name="couleur" class="form-control @error('couleur') is-invalid @enderror" id="couleur" placeholder="couleur du vehicule">
        </div>

        <div class="mb-3">
    <label class="form-label">Prix de location / jour (FCFA)</label>
    <input type="number" name="prix_journalier"
           class="form-control"
           placeholder="Ex: 5000">
</div>


        <!-- <div class="mb-3">
          <label class="form-label">Prix journalier (FCFA)</label>
           <input type="number" name="prix_journalier" class="form-control" required>
        </div> -->



       <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit">
        <i class="bi bi-check-circle"></i> Ajouter le véhicule
    </button>

    <a href="{{ route('vehicule.index') }}" class="btn btn-secondary ms-2">
        <i class="bi bi-arrow-left"></i> Retour à la liste
    </a>
</div>
 

        
    </form>

   

