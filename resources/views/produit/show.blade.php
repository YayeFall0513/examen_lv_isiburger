@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10" style="max-width: 1100px; margin: 0 auto; font-family: sans-serif;">
    
    <div style="margin-bottom: 30px;">
        <a href="{{ route('produits.index') }}" 
           style="background-color: #f3f4f6; color: #1f2937 !important; padding: 10px 20px; border-radius: 10px; font-weight: bold; text-decoration: none; display: inline-flex; align-items: center; border: 1px solid #e5e7eb; font-size: 14px;">
           <span style="margin-right: 8px;">⬅</span> Retour au menu
        </a>
    </div>

    <div style="background: white; border-radius: 25px; box-shadow: 0 15px 40px rgba(0,0,0,0.06); border: 1px solid #f3f4f6; overflow: hidden; display: flex; flex-wrap: wrap;">
        
        <div style="flex: 1 1 400px; background-color: #f9fafb; display: flex; align-items: center; justify-content: center; padding: 40px; border-right: 1px solid #f3f4f6;">
            @if($produit->image)
                <img src="{{ asset('storage/' . $produit->image) }}" 
                     style="max-width: 100%; height: auto; max-height: 380px; object-fit: contain; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 4px solid white;" 
                     alt="{{ $produit->nom }}">
            @else
                <div style="font-size: 120px; color: #e5e7eb;">🍔</div>
            @endif
        </div>

        <div style="flex: 1 1 400px; padding: 50px;">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 25px;">
                <h1 style="font-size: 36px; font-weight: 900; color: #111827; margin: 0; text-transform: uppercase;">
                    {{ $produit->nom }}
                </h1>
                
                <div style="background: #fee2e2; color: #991b1b; padding: 10px 20px; border-radius: 30px; font-weight: 900; font-size: 20px; white-space: nowrap;">
                    {{ number_format($produit->prix, 0, ',', ' ') }} <small style="font-size: 12px; font-weight: 700;">FCFA</small>
                </div>
            </div>

            <p style="font-size: 17px; color: #4b5563; line-height: 1.7; margin-bottom: 30px; font-weight: 500;">
                {{ $produit->description ?? 'Aucune description détaillée n’est disponible pour ce burger.' }}
            </p>

            @if($produit->stock > 0)
                <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; font-weight: bold; font-size: 14px; margin-bottom: 40px; border-left: 4px solid #22c55e;">
                    ✅ Actuellement en stock ({{ $produit->stock }} disponibles)
                </div>

                <form action="{{ route('commandes.store') }}" method="POST">
                    @csrf
                    <div style="display: flex; gap: 15px; align-items: center;">
                        <div style="width: 100px;">
                            <label style="display: block; font-size: 11px; font-weight: 800; color: #9ca3af; text-transform: uppercase; margin-bottom: 5px;">Quantité</label>
                            <input type="number" 
                                   name="produits[{{ $produit->id }}]" 
                                   value="1" 
                                   min="1" 
                                   max="{{ $produit->stock }}"
                                   style="width: 100%; padding: 12px; border-radius: 10px; border: 2px solid #e5e7eb; text-align: center; font-weight: bold; font-size: 16px; background: #f9fafb;">
                        </div>
                        
                        <button type="submit" 
                                style="flex-grow: 1; background-color: #10b981; color: white !important; padding: 16px; border-radius: 12px; border: none; font-size: 16px; font-weight: bold; cursor: pointer; text-transform: uppercase; margin-top: 18px; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2); transition: 0.3s;">
                            🛒 CONFIRMER MA COMMANDE
                        </button>
                    </div>
                </form>
            @else
                <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 12px; font-weight: bold; font-size: 14px; margin-bottom: 40px; border-left: 4px solid #ef4444;">
                    ❌ Rupture de stock
                </div>
                <button disabled style="width: 100%; background-color: #e5e7eb; color: #9ca3af !important; padding: 16px; border-radius: 12px; border: none; font-size: 16px; font-weight: bold; cursor: not-allowed; text-transform: uppercase;">
                    Produit indisponible
                </button>
            @endif

        </div>
    </div>
</div>
@endsection