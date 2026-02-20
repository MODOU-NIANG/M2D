@extends('layouts.app')

@section('titlePage')
    La liste des locations
@endsection

@section('content')
<div class="container">

         <h2 class="mt-5 mb-3">@yield('titlePage')</h2>

         <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#addLocationModal">
         <i class="bi bi-plus-circle"></i> Ajouter une location
       </button>


       <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">@yield('titlePage')</h3>

        <!-- Bouton popup -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClientModal">
            <i class="bi bi-person-plus"></i> Ajouter un client
        </button>
    </div>


    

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
                <!-- <th>ID</th> -->
                <th>Durée</th>
                <th>Prix total</th>
                <th>Client</th>
                <th>Véhicule</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @forelse ($locations as $item)
            <tr>
                <!-- <td>{{ $item->id }}</td> -->

                <td>
                    {{ \Carbon\Carbon::parse($item->date_debut)
                        ->diffInDays(\Carbon\Carbon::parse($item->date_fin)) }}
                    jours
                </td>

                <td>
                    <strong>{{ number_format($item->prix_location, 0, ',', ' ') }} FCFA</strong>
                </td>

                <td>
                    {{ $item->client?->nom }} {{ $item->client?->prenom }}
                </td>

                {{-- VEHICULE + IMAGE + PRIX --}}
                <td>
                    @if($item->vehicule && $item->vehicule->image)
                        <img src="{{ asset('storage/vehicules/'.$item->vehicule->image) }}"
                             width="80"
                             class="img-thumbnail mb-1">
                        <br>
                    @else
                        <span class="text-muted">Pas d’image</span><br>
                    @endif

                    <strong>{{ $item->vehicule?->numero_plaque }}</strong><br>

                    <small class="text-muted">
                        {{ number_format($item->vehicule?->prix_journalier, 0, ',', ' ') }}
                        FCFA / jour
                    </small>
                </td>

                {{-- ACTIONS --}}
                <td>
                    <a href="{{ route('location.show', $item->id) }}"
                       class="btn btn-info btn-sm mb-1">
                        ✏️ Modifier
                    </a>

                    <form action="{{ route('location.destroy', $item->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous vraiment supprimer cette location ?')">
                            🗑️ Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Aucune location enregistrée
                </td>
            </tr>
        @endforelse

        
        </tbody>
        
    </table>
    </div>
</div>

   <!-- ================= MODAL AJOUT LOCATION ================= -->
<div class="modal fade" id="addLocationModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header justify-content-center">
                <h4 class="modal-title fw-bold text-primary">
                    Ajouter une location
                </h4>
                <button type="button"
                        class="btn-close position-absolute end-0 me-3"
                        data-bs-dismiss="modal"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('location.store') }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="row g-3">

                        <!-- Client -->
                        <div class="col-md-6">
                            <label class="form-label">Client</label>
                            <select name="client_id" class="form-select" required>
                                <option value="">-- Sélectionner un client --</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">
                                        {{ $client->nom }} {{ $client->prenom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Véhicule -->
                        <div class="col-md-6">
                            <label class="form-label">Véhicule</label>
                            <select name="vehicule_id" class="form-select" required>
                                <option value="">-- Sélectionner un véhicule --</option>
                                @foreach($vehicules as $vehicule)
                                    <option value="{{ $vehicule->id }}">
                                        {{ $vehicule->numero_plaque }}
                                        ({{ number_format($vehicule->prix_journalier, 0, ',', ' ') }} FCFA/jour)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date début -->
                        <div class="col-md-6">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut"
                                   class="form-control" required>
                        </div>

                        <!-- Date fin -->
                        <div class="col-md-6">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin"
                                   class="form-control" required>
                        </div>

                    </div>

                  
                </div>

                <!-- Footer -->
                <div class="modal-footer justify-content-center">
                    <button type="button"
                            class="btn btn-outline-secondary px-4"
                            data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <button type="submit"
                            class="btn btn-success px-4">
                        Enregistrer
                    </button>
                </div>

                <div>
                    <a href="{{ route('paiement.create', $item->id) }}"
                         class="btn btn-sm btn-success">
                         <i class="bi bi-credit-card"></i> Payer
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
