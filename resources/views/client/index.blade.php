@extends('layouts.app')

@section('titlePage')
Voir la liste des clients
@endsection

@section('content')
<div class="container mt-4">

    <!-- Titre + actions -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">@yield('titlePage')</h3>

        <!-- Bouton popup -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClientModal">
            <i class="bi bi-person-plus"></i> Ajouter un client
        </button>
    </div>

    <!-- Message succès -->
    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <!-- <th>ID</th> -->
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($clients as $item)
                    <tr>
                        <!-- <td>{{ $item->id }}</td> -->
                        <td>{{ $item->nom }}</td>
                        <td>{{ $item->prenom }}</td>
                        <td>{{ $item->adresse }}</td>
                        <td>{{ $item->telephone }}</td>

                        <td class="text-center">
                            <a href="{{ route('client.edit', $item->id) }}"
                               class="btn btn-sm btn-info me-1">
                                <i class="bi bi-pencil-square"></i>
                                Modifier
                            </a>

                            <form action="{{ route('client.destroy', $item->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Aucun client enregistré
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ================= MODAL AJOUT CLIENT ================= -->
<!-- ================= MODAL AJOUT CLIENT ================= -->
<div class="modal fade" id="addClientModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header justify-content-center">
                <h4 class="modal-title fw-bold text-primary">
                    Ajouter un client
                </h4>
                <button type="button" class="btn-close position-absolute end-0 me-3"
                        data-bs-dismiss="modal"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('client.store') }}" method="POST">
                @csrf

                <div class="modal-body px-4">

                    <div class="row g-3">

                        <!-- Nom -->
                        <div class="col-md-6">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>

                        <!-- Prénom -->
                        <div class="col-md-6">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="prenom" class="form-control" required>
                        </div>

                        <!-- Adresse -->
                        <div class="col-md-6">
                            <label class="form-label">Adresse</label>
                            <input type="text" name="adresse" class="form-control">
                        </div>

                        <!-- Téléphone -->
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control">
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4"
                            data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-success px-4">
                        Enregistrer
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
