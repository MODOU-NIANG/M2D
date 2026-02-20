@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Tableau de bord</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="{{ route('client.index') }}" class="btn btn-primary w-100 p-4">
                <i class="bi bi-people fs-3"></i><br>
                Gérer les clients
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('vehicule.index') }}" class="btn btn-success w-100 p-4">
                <i class="bi bi-car-front fs-3"></i><br>
                Gérer les véhicules
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('location.index') }}" class="btn btn-warning w-100 p-4">
                <i class="bi bi-journal-check fs-3"></i><br>
                Gérer les locations
            </a>
        </div>
    </div>
</div>
@endsection
