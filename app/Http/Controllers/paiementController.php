<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Location;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    /**
     * Afficher le formulaire de paiement d'une location
     */
    public function create($locationId)
    {
        $location = Location::with('paiements')->findOrFail($locationId);

        // 🔒 Bloquer si déjà payée
        if ($location->paiements()->where('statut', 'payé')->exists()) {
            return redirect()
                ->route('location.index')
                ->withErrors('Cette location est déjà payée.');
        }

        return view('paiement.create', compact('location'));
    }

    /**
     * Enregistrer le paiement
     */
    public function store(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'montant'     => 'required|numeric|min:1',
            'methode'     => 'required|string',
        ]);

        $location = Location::with('paiements')->findOrFail($request->location_id);

        // 🔒 Sécurité : double paiement interdit
        if ($location->paiements()->where('statut', 'payé')->exists()) {
            return back()->withErrors([
                'paiement' => 'Cette location a déjà été payée.'
            ]);
        }

        // 💳 Paiement simulé
        Paiement::create([
            'location_id' => $location->id,
            'montant'     => $request->montant,
            'methode'     => $request->methode,
            'statut'      => 'payé', // simulé
            'reference'   => 'PAY-' . strtoupper(uniqid()),
        ]);

        return redirect()
            ->route('location.index')
            ->with('status', 'Paiement effectué avec succès.');
    }

    /**
     * Historique des paiements
     */
    public function index()
    {
        $paiements = Paiement::with('location.client', 'location.vehicule')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('paiement.index', compact('paiements'));
    }

    /**
     * Supprimer un paiement (optionnel / admin)
     */
    public function destroy($id)
    {
        $paiement = Paiement::findOrFail($id);
        $paiement->delete();

        return back()->with('status', 'Paiement supprimé.');
    }
}