@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-4">

    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-4xl font-extrabold text-gray-900">Passer une commande 🍔</h1>
            <p class="text-gray-500 mt-2 font-medium">Sélectionnez vos burgers préférés et validez votre panier.</p>
        </div>
        <a href="{{ route('produits.index') }}" class="text-blue-600 font-bold hover:underline">
            ← Retour au menu
        </a>
    </div>

    <form action="{{ route('commandes.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($produits as $produit)
                <div class="flex items-center bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    
                    <div class="flex-shrink-0 mr-6">
                        @if($produit->image)
                            <img src="{{ asset('storage/' . $produit->image) }}" 
                                 class="w-24 h-24 object-cover rounded-xl border border-gray-50" 
                                 alt="{{ $produit->nom }}">
                        @else
                            <div class="w-24 h-24 bg-gray-100 rounded-xl flex items-center justify-center text-3xl">🍔</div>
                        @endif
                    </div>

                    <div class="flex-grow">
                        <h2 class="text-lg font-bold text-gray-900">{{ $produit->nom }}</h2>
                        <p class="text-orange-600 font-black mb-3">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
                        
                        <div class="flex items-center">
                            <label class="text-xs font-bold text-gray-400 uppercase mr-3">Quantité :</label>
                            <input type="number" 
                                   name="produits[{{ $produit->id }}]" 
                                   min="0" 
                                   max="{{ $produit->stock }}"
                                   value="0"
                                   class="w-16 border-2 border-gray-100 rounded-lg px-2 py-1 text-center font-bold focus:border-blue-500 focus:outline-none bg-gray-50">
                            <span class="ml-2 text-xs text-gray-400">({{ $produit->stock }} dispo)</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="sticky bottom-8 mt-12 bg-white p-6 rounded-3xl shadow-2xl border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Prêt à déguster ?</p>
                <p class="text-sm text-gray-600">Vérifiez bien vos quantités avant de valider.</p>
            </div>
            
            <button type="submit" 
                class="bg-green-600 hover:bg-green-700 text-white px-10 py-4 rounded-2xl font-black text-lg shadow-lg shadow-green-200 transition-all transform active:scale-95 uppercase tracking-wider">
                🚀 Valider ma commande
            </button>
        </div>

    </form>
</div>
@endsection