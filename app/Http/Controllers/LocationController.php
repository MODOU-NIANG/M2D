<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Client;
use App\Models\Vehicule;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::with(['client', 'vehicule'])->get();
        $clients = Client::all();
        $vehicules = Vehicule::all();

        return view('location.index', compact(
            'locations',
            'clients',
            'vehicules'
        ));
    }

    public function create()
    {
        $clients = Client::all();
        $vehicules = Vehicule::all();

        return view('location.add', compact('clients', 'vehicules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_debut'  => 'required|date',
            'date_fin'    => 'required|date|after_or_equal:date_debut',
            'client_id'   => 'required',
            'vehicule_id' => 'required',
        ]);

        $vehicule = Vehicule::findOrFail($request->vehicule_id);

        // 🔒 Vérification disponibilité
        $dejaLoue = Location::where('vehicule_id', $vehicule->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('date_debut', [$request->date_debut, $request->date_fin])
                      ->orWhereBetween('date_fin', [$request->date_debut, $request->date_fin])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('date_debut', '<=', $request->date_debut)
                            ->where('date_fin', '>=', $request->date_fin);
                      });
            })
            ->exists();

        if ($dejaLoue) {
            return back()
                ->withErrors(['vehicule_id' => 'Ce véhicule est déjà loué pour cette période.'])
                ->withInput();
        }

        // 📅 Calcul prix
        $dateDebut = Carbon::parse($request->date_debut);
        $dateFin   = Carbon::parse($request->date_fin);

        $nbJours = $dateDebut->diffInDays($dateFin);
        $nbJours = $nbJours == 0 ? 1 : $nbJours;

        $prixTotal = $nbJours * $vehicule->prix_journalier;

        Location::create([
            'date_debut'    => $request->date_debut,
            'date_fin'      => $request->date_fin,
            'prix_location' => $prixTotal,
            'client_id'     => $request->client_id,
            'vehicule_id'   => $vehicule->id,
        ]);

        return redirect()
            ->route('location.index')
            ->with('status', 'Location ajoutée avec succès');
    }

    public function show(string $id)
    {
        $location = Location::findOrFail($id);
        $clients = Client::all();
        $vehicules = Vehicule::all();

        return view('location.show', compact('location', 'clients', 'vehicules'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'date_debut'  => 'required|date',
            'date_fin'    => 'required|date|after_or_equal:date_debut',
            'client_id'   => 'required',
            'vehicule_id' => 'required',
        ]);

        $location = Location::findOrFail($id);
        $vehicule = Vehicule::findOrFail($request->vehicule_id);

        // 🔒 Vérification disponibilité (en excluant la location actuelle)
        $dejaLoue = Location::where('vehicule_id', $vehicule->id)
            ->where('id', '!=', $location->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('date_debut', [$request->date_debut, $request->date_fin])
                      ->orWhereBetween('date_fin', [$request->date_debut, $request->date_fin])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('date_debut', '<=', $request->date_debut)
                            ->where('date_fin', '>=', $request->date_fin);
                      });
            })
            ->exists();

        if ($dejaLoue) {
            return back()
                ->withErrors(['vehicule_id' => 'Ce véhicule est déjà loué pour cette période.'])
                ->withInput();
        }

        $nbJours = Carbon::parse($request->date_debut)
            ->diffInDays(Carbon::parse($request->date_fin));

        $nbJours = $nbJours == 0 ? 1 : $nbJours;

        $location->update([
            'date_debut'    => $request->date_debut,
            'date_fin'      => $request->date_fin,
            'prix_location' => $nbJours * $vehicule->prix_journalier,
            'client_id'     => $request->client_id,
            'vehicule_id'   => $vehicule->id,
        ]);

        return redirect()
            ->route('location.index')
            ->with('status', 'Location modifiée avec succès');
    }

    public function destroy(string $id)
    {
        $location = Location::findOrFail($id);
        $location->delete();

        return redirect()
            ->route('location.index')
            ->with('status', 'Location supprimée avec succès');
    }
}
