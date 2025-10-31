<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
      
    public function create()
    {
        return view("clients.create");
    }
    
    
    public function index()
    {
        $clients = Client::orderBy('id', 'desc')->paginate(10);
        return view("clients.index", compact("clients"));
    }
    
    
    // Traitement du formulaire
    public function save(Request $request)
    {
        //dd($request->all());

        $request->validate([
            'nom' => 'required|string|max:50',
            'prenom' => 'required|string|max:50',
            'genre' => 'required|in:masculin,feminin',
            'email' => 'required|email|unique:clients,email',
            'tel' => 'required|string|max:20',
            'ville' => 'required|string|max:100',
        ]);
        $client = new Client();
        $client->nom = $request->nom;
        $client->prenom = $request->prenom;
        $client->genre = $request->genre;
        $client->tel = $request->tel;
        $client->email = $request->email;
        $client->ville = $request->ville;

        //dd($client);
        $client->save();
        //dd($client);

        return redirect()->route('clients.index')->with('success', 'Client ajouté avec succès !');
    }


    // Formulaire d'édition
    public function edit(Client $client)
    {
        return view("clients.edit", compact("client"));
    }
    
    public function update(Request $request, Client $client)
    {        
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'genre' => 'required',
            'tel' => 'required',
            'email' => 'required|email|unique:clients,email,' . $client->id,  //Explication 
            'ville' => 'required',
        ]);

        $client->update($request->all());

        return redirect()->route('clients.index')->with('success', 'Client modifié avec succès');
        
    }

    // Suppression
    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client supprimé avec succès');
    }



}
