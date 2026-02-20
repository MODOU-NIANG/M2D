@extends('layouts.app')

@section('titlePage', 'Ajouter un client')

@section('content')
<div class="container">
    @if(session('status'))
    <div class="alert alert.sucess">
        {{session('status')}}

        @endif
    </div>

    <h2>Ajouter un client</h2>


    <form action="{{route ('client.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" id="nom"  value="{{old ('nom') }}" placeholder="Nom du client">
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" id="prenom" value="{{old ('prenom') }}" placeholder="Prénom du client">
        </div>

        <div class="mb-3">
            <label for="adresse" class="form-label">Adresse</label>
            <input type="text" name="adresse" class="form-control @error('adresse') is-invalid @enderror" id="adresse" value="{{old ('adresse') }}" placeholder="Adresse du client">
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" id="telephone" value="{{old ('telephone') }}" placeholder="Numéro téléphone du client">
        </div>

        <div class="col-12">
            <button class="btn btn-primary" type="submit">ajouter une client</button>
        </div>

        
    </form>
</div>
@endsection
