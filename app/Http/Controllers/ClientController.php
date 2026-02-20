<?php

namespace App\Http\Controllers;

use App\Models\client;
use Illuminate\Http\Request;

class clientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = client::all();
        return view('client.index' , compact('clients'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('client.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'=> 'required',
            'prenom'=> 'required',
            'adresse'=> 'required',
            'telephone'=> 'required',
        ]);

        $client = new client();

        $client->nom = $request->nom;
        $client->prenom = $request->prenom;
        $client->adresse = $request->adresse;
        $client->telephone = $request->telephone;

        $client ->save();
        return redirect()->route('client.index')->with('status','le client a ete enregistre avec success');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $client = client::find($id);
        return view('client.edit' , compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([

            'nom'=> 'required',
            'prenom'=> 'required',
            'adresse'=> 'required',
            'telephone'=> 'required',
        ]);

        $client = client::find($id);

        $client->nom = $request->nom;
        $client->prenom = $request -> prenom;
        $client->adresse = $request->adresse;
        $client->telephone = $request->telephone;

        $client->save();

        return redirect()->route('client.index')->with('status','client modifier avec succese');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $client = client::find($id);
        $client->delete();

                return redirect()->route('client.index')->with('status','client a ete supprimer avec succese');

    }
}
