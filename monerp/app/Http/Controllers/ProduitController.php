<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use App\Models\Categorie;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit:: orderBy('id', 'desc')->paginate(10);;
        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('produits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'libelle' => 'required|unique:produits|min:2|max:50',
            'description' => 'nullable|max:100',
            'categorie_id' => 'required|exists:categories,id',
        ], [
            'libelle.required' => 'Le libellé est obligatoire.',
            'libelle.unique' => 'Ce libellé existe déjà.',
            'libelle.min' => 'Le libellé doit contenir au moins 2 caractères.',
            'libelle.max' => 'Le libellé ne doit pas dépasser 10 caractères.',
            'categorie_id.required' => 'Veuillez sélectionner une catégorie.',
            'categorie_id.exists' => 'La catégorie sélectionnée est invalide.',
            'description.max' => 'La description ne doit pas dépasser 100 caractères.',
        ]);

        Produit::create($validated);

        return redirect()->route('produits.index')->with('success', 'Produit ajouté avec succès !');
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::all();
        return view('produits.edit', compact('produit', 'categories'));
    }
    
    public function update(Request $request, Produit $produit)
    {
        // Validation
        $validated = $request->validate([
            'libelle' => 'required|min:2|max:50|unique:produits,libelle,' . $produit->id,
            'description' => 'nullable|max:100',
            'categorie_id' => 'required|exists:categories,id',
        ], [
            'libelle.required' => 'Le libellé est obligatoire.',
            'libelle.unique' => 'Ce libellé existe déjà.',
            'libelle.min' => 'Le libellé doit contenir au moins 2 caractères.',
            'libelle.max' => 'Le libellé ne doit pas dépasser 10 caractères.',
            'categorie_id.required' => 'Veuillez sélectionner une catégorie.',
            'categorie_id.exists' => 'La catégorie sélectionnée est invalide.',
            'description.max' => 'La description ne doit pas dépasser 100 caractères.',
        ]);
        
        $produit->update($validated);

        return redirect()->route('produits.index')->with('success', 'Produit modifié avec succès !');
    }   

    public function destroy(Produit $produit)
{
    // Supprimer le produit
    $produit->delete();

    // Rediriger avec message de succès
    return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès !');
}

}
