<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Récupérer toutes les Categories
        $categories = Categorie::orderBy('id', 'desc')->paginate(10);

        // Envoyer les données à la vue
        return view('categories.index', compact('categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       Categorie::create(array(
            'libelle' => $request->libelle            
        ));
        return redirect()->route('categories.index')->with('success', 'Categorie ajoutée avec succès !');

    }

    /**
     * Display the specified resource.
     */
    public function show(Categorie $categorie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categorie $categorie)
    {
        return view('categories.edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categorie $categorie)
    {
        $request->validate([
            'libelle' => 'required',
            
        ]);

        $categorie->update($request->all());

        return redirect()->route('categories.index')->with('success', 'Categorie modifié avec succès');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $categorie)
    {
                $categorie->delete();

        return redirect()->route('categories.index')->with('success', 'Categorie supprimée avec succès');

    }
}
