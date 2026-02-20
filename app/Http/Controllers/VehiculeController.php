<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicules = Vehicule::all();
        return view('vehicule.index', compact('vehicules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehicule.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'numero_plaque'   => 'required',
            'marque'          => 'required',
            'modele'          => 'required',
            'couleur'         => 'required',
            'prix_journalier' => 'required|numeric|min:0',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $vehicule = new Vehicule();

        // Champs texte
        $vehicule->numero_plaque   = $request->numero_plaque;
        $vehicule->marque          = $request->marque;
        $vehicule->modele          = $request->modele;
        $vehicule->couleur         = $request->couleur;
        $vehicule->prix_journalier = $request->prix_journalier;

        // Image (optionnelle)
        if ($request->hasFile('image')) {
            $imageName = uniqid() . '.' . $request->image->extension();
            $request->image->storeAs('vehicules', $imageName, 'public');
            $vehicule->image = $imageName;
        }

        $vehicule->save();

        return redirect()
            ->route('vehicule.index')
            ->with('status', 'Le véhicule a été enregistré avec succès');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vehicule = Vehicule::findOrFail($id);
        return view('vehicule.edit', compact('vehicule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'numero_plaque'   => 'required',
            'marque'          => 'required',
            'modele'          => 'required',
            'couleur'         => 'required',
            'prix_journalier' => 'required|numeric|min:0',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $vehicule = Vehicule::findOrFail($id);

        // Champs texte
        $vehicule->numero_plaque   = $request->numero_plaque;
        $vehicule->marque          = $request->marque;
        $vehicule->modele          = $request->modele;
        $vehicule->couleur         = $request->couleur;
        $vehicule->prix_journalier = $request->prix_journalier;

        // Image (optionnelle)
        if ($request->hasFile('image')) {
            $imageName = uniqid() . '.' . $request->image->extension();
            $request->image->storeAs('vehicules', $imageName, 'public');
            $vehicule->image = $imageName;
        }

        $vehicule->save();

        return redirect()
            ->route('vehicule.index')
            ->with('status', 'Véhicule modifié avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vehicule = Vehicule::findOrFail($id);
        $vehicule->delete();

        return redirect()
            ->route('vehicule.index')
            ->with('status', 'Véhicule supprimé avec succès');
    }
}
