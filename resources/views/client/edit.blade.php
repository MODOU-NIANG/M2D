@extends('layouts.app')

@section('titlePage')
Modifier un client
@endsection

@section('content')
<div class="container">

<h2 class="mt-5 mb-3">Modifier le client</h2>

<form action="{{ route('client.update', $client->id) }}" method="POST">
    @csrf
      @method('PUT')
  
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="nom" class="form-control"
               value="{{ old('nom', $client->nom) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Prénom</label>
        <input type="text" name="prenom" class="form-control"
               value="{{ old('prenom', $client->prenom) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Adresse</label>
        <input type="text" name="adresse" class="form-control"
               value="{{ old('adresse', $client->adresse) }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Téléphone</label>
        <input type="text" name="telephone" class="form-control"
               value="{{ old('telephone', $client->telephone) }}">
    </div>

    <button class="btn btn-success">Mettre à jour</button>
    <a href="{{ route('client.index') }}" class="btn btn-secondary">Retour</a>

</form>

</div>
@endsection

