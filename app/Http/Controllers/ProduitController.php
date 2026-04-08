<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Produit::query();

        // Filtre par libellé (nom du burger)
        if (request()->filled('search')) {
        $searchTerm = strtolower(request('search'));
        $query->whereRaw('LOWER(nom) LIKE ?', ["%{$searchTerm}%"]);
    }

    // Filtre par prix 
    if (request()->filled('prix_max')) {
        $prixMax = (int) request('prix_max');
        $query->where('prix', '<=', $prixMax);
    }
        // On garde la pagination, mais on ajoute appends() 
        // pour que les filtres restent actifs quand on change de page
        $produits = $query->paginate(5)->appends(request()->query());

        return view('produit.produit', ['produits' => $produits]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('produit.add');
    }

        public function archive(Produit $produit)
    {
        
        $produit->is_archived = !$produit->is_archived;
        $produit->save();

        $message = $produit->is_archived ? 'Produit archivé avec succès.' : 'Produit restauré.';
        return back()->with('success', $message);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $produit = new Produit();
        $produit->nom = $request['nom'];
        $produit->description = $request['description'];
        $produit->prix = $request['prix'];
        $produit->stock = $request['stock'];
        $produit->is_active = true;

        if ($request->hasFile('image')) {
        //  On stocke le fichier dans le dossier 'burgers' du disque 'public'
        $path = $request->file('image')->store('burgers', 'public');
        
        //  On enregistre le chemin dans la base de données
        $produit->image = $path;
    }

        $produit->save();

        return to_route('produits.index')->with('success','Burger ajouté avec success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        return view('produit.show', compact('produit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit)
    {
        return view('produit.edit', ['produit' => $produit]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produit $produit)
    {
        
     

        $produit->nom = $request['nom'];
        $produit->description = $request['description'];
        $produit->prix = $request['prix'];
        $produit->stock = $request['stock'];

        $produit->save();

        return to_route('produits.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
       
        $produit->delete();

        return to_route('produits.index');
    }
}
