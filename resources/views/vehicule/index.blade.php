@extends('layouts.app')

@section('titlePage')
    Liste des véhicules
@endsection

@section('content')
<div class="container">

    <h2 class="mt-5 mb-3">@yield('titlePage')</h2>
            <button class="btn btn-primary mb-3"
                     data-bs-toggle="modal"
                    data-bs-target="#addVehiculeModal">
              <i class="bi bi-plus-circle"></i> Ajouter un véhicule
            </button>


    @if(session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <hr>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <!-- <th>#</th> -->
                    <th>Image</th>
                    <th>Numéro plaque</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Couleur</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($vehicules as $item)
                <tr>
                    <!-- <td>{{ $item->id }}</td> -->

                    {{-- IMAGE + PRIX (REMPLACE L’ANCIENNE IMAGE) --}}
                    <td class="text-center">
                        @if($item->image)
                            <img src="{{ asset('storage/vehicules/'.$item->image) }}"
                                 width="100"
                                 class="img-thumbnail mb-2"
                                 style="object-fit: cover;">
                        @else
                            <span class="badge bg-secondary">Aucune image</span>
                        @endif

                        <div class="fw-bold">
                            {{ $item->numero_plaque }}
                        </div>

                        <small class="text-muted">
                            {{ number_format($item->prix_journalier, 0, ',', ' ') }} FCFA / jour
                        </small>
                    </td>

                    <td>{{ $item->numero_plaque }}</td>
                    <td>{{ $item->marque }}</td>
                    <td>{{ $item->modele }}</td>
                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $item->couleur }}
                        </span>
                    </td>

                    <td class="text-center">
                        <a href="{{ route('vehicule.edit', $item->id) }}"
                           class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <form action="{{ route('vehicule.destroy', $item->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce véhicule ?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>

<!-- ================= MODAL AJOUT VEHICULE ================= -->
<div class="modal fade" id="addVehiculeModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header justify-content-center">
                <h4 class="modal-title fw-bold text-primary">
                    Ajouter un véhicule
                </h4>
                <button type="button"
                        class="btn-close position-absolute end-0 me-3"
                        data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('vehicule.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Numéro plaque</label>
                            <input type="text" name="numero_plaque" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Marque</label>
                            <input type="text" name="marque" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Modèle</label>
                            <input type="text" name="modele" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Couleur</label>
                            <input type="text" name="couleur" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Prix / jour (FCFA)</label>
                            <input type="number" name="prix_journalier" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                    </div>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-success">
                        Enregistrer
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
