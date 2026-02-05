<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProduitController extends Controller
{
    /**
     * Liste des produits
     */
    public function index(Request $request)
    {
        $query = Produit::query();
        
        if ($request->has('search')) {
            $query->where('designation', 'like', '%' . $request->search . '%');
        }
        
        if ($request->has('stock_faible')) {
            $query->where('stock', '<', 10);
        }
        
        $produits = $query->paginate(20);
        
        return view('produits.index', compact('produits'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('produits.create');
    }

    /**
     * Créer un produit
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'designation' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Produit::create($request->all());
        
        return redirect()->route('produits.index')
            ->with('success', 'Produit créé avec succès.');
    }

    /**
     * Afficher un produit
     */
    public function show($id)
    {
        $produit = Produit::with('commandes.client')->findOrFail($id);
        
        return view('produits.show', compact('produit'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit($id)
    {
        $produit = Produit::findOrFail($id);
        
        return view('produits.edit', compact('produit'));
    }

    /**
     * Mettre à jour un produit
     */
    public function update(Request $request, $id)
    {
        $produit = Produit::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'designation' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $produit->update($request->all());
        
        return redirect()->route('produits.show', $produit)
            ->with('success', 'Produit mis à jour avec succès.');
    }

    /**
     * Supprimer un produit
     */
    public function destroy($id)
    {
        $produit = Produit::findOrFail($id);
        
        // Vérifier si le produit est utilisé dans des commandes
        if ($produit->commandes()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Ce produit ne peut pas être supprimé car il est utilisé dans des commandes.');
        }
        
        $produit->delete();
        
        return redirect()->route('produits.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}
