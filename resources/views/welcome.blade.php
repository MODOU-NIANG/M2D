@extends('layouts.app')

@section('content')

<div class="container mt-5">

    {{-- ====== CAROUSEL DES VEHICULES ====== --}}
    <div id="vehiculeCarousel" class="carousel slide mb-5" data-bs-ride="carousel">

        <div class="carousel-indicators">
            <button type="button" data-bs-target="#vehiculeCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#vehiculeCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#vehiculeCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner rounded shadow">
            <div class="carousel-item active">
                <img src="{{ asset('images/car1.jpg') }}" width="100"
                     class="d-block w-100"
                     style="height:400px;  object-fit:cover;">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Véhicules modernes</h5>
                    <p>Confort et sécurité garantis</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/cart2.jpg') }}"
                     class="d-block w-100"
                     style="height:450px; object-fit:cover;">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Large choix</h5>
                    <p>Des véhicules pour tous les besoins</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/cart3.jpg') }}"
                     class="d-block w-100"
                     style="height:450px; object-fit:cover;">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Location simple</h5>
                    <p>Rapide et efficace</p>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#vehiculeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#vehiculeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    {{-- ====== TEXTE INTRO ====== --}}
    <div class="text-center mb-5">
        <h1 class="mb-3">🚗 Application de Gestion des Locations</h1>
        <p class="lead">
            Gérez facilement vos clients, véhicules et locations en toute simplicité.
        </p>
    </div>

    {{-- ====== CARTES ====== --}}
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5 class="card-title">👤 Clients</h5>
                    <p class="card-text">Gérer les informations des clients.</p>
                    <a href="{{ route('client.index') }}" class="btn btn-primary">Voir</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5 class="card-title">🚙 Véhicules</h5>
                    <p class="card-text">Gérer les véhicules disponibles.</p>
                    <a href="{{ route('vehicule.index') }}" class="btn btn-primary">Voir</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5 class="card-title">📅 Locations</h5>
                    <p class="card-text">Gérer les locations de véhicules.</p>
                    <a href="{{ route('location.index') }}" class="btn btn-primary">Voir</a>
                </div>
            </div>
        </div>
    </div>

    {{-- ====== FORMULAIRE DE CONTACT ====== --}}
    <hr class="my-5">

    <h3 class="mb-3">Contactez-nous</h3>

    <form method="POST" action="#">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" class="form-control" placeholder="Votre nom">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" placeholder="Votre email">
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" rows="4" placeholder="Votre message"></textarea>
        </div>

        <button class="btn btn-primary">Envoyer</button>
    </form>

</div>

@endsection
