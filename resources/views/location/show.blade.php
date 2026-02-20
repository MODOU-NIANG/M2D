@extends('layouts.app')

@section('titlePage')
    Modifier une location
@endsection

@section('content')

<h2 class="mb-4">Modifier une location</h2>

<form action="{{ route('location.update', $location->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Date de début</label>
            <input type="date"
                   name="date_debut"
                   value="{{ $location->date_debut }}"
                   class="form-control"
                   required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Date de fin</label>
            <input type="date"
                   name="date_fin"
                   value="{{ $location->date_fin }}"
                   class="form-control"
                   required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Client</label>
            <select name="client_id" class="form-select" required>
                @foreach($clients as $item)
                    <option value="{{ $item->id }}"
                        {{ $location->client_id == $item->id ? 'selected' : '' }}>
                        {{ $item->nom }} {{ $item->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Véhicule</label>
<select class="form-select @error('vehicule_id') is-invalid @enderror"
        name="vehicule_id"
        required>                @foreach($vehicules as $item)
                    <option value="{{ $item->id }}"
                        {{ $location->vehicule_id == $item->id ? 'selected' : '' }}>
                        {{ $item->numero_plaque }} - {{ $item->marque }}
                    </option>
                @endforeach
            </select>

            @error('vehicule_id')
    <div class="invalid-feedback d-block">
        {{ $message }}
    </div>
@enderror
        </div>

        <div class="col-12 mt-3">
            <button class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Modifier la location
            </button>
        </div>

    </div>
</form>

@endsection
