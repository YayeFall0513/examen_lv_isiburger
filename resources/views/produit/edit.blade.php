@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12" style="padding-top: 50px; padding-bottom: 100px; max-width: 700px; margin: 0 auto;">
    
    <h1 style="font-family: ui-sans-serif, system-ui; font-weight: 800; font-size: 30px; color: #111827; margin-bottom: 30px; text-transform: uppercase;">
        Modifier le Burger ✍️
    </h1>

    <div style="background: white; border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f3f4f6; padding: 40px;">
        
        <form action="{{ route('produits.update', $produit->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 8px; text-transform: uppercase;">Nom du burger</label>
                <input type="text" name="nom" required value="{{ old('nom', $produit->nom) }}" 
                    style="width: 100%; padding: 14px; border-radius: 12px; border: 2px solid #e5e7eb; background: #f9fafb; font-size: 16px;">
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 8px; text-transform: uppercase;">Prix (FCFA)</label>
                <input type="number" name="prix" required value="{{ old('prix', $produit->prix) }}" 
                    style="width: 100%; padding: 14px; border-radius: 12px; border: 2px solid #e5e7eb; background: #f9fafb; font-size: 16px;">
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 8px; text-transform: uppercase;">Description</label>
                <textarea name="description" rows="3" style="width: 100%; padding: 14px; border-radius: 12px; border: 2px solid #e5e7eb; background: #f9fafb; font-size: 16px;">{{ old('description', $produit->description) }}</textarea>
            </div>

            <div style="display: flex; gap: 20px; margin-bottom: 24px;">
                <div style="flex: 1;">
                    <label style="font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px; text-transform: uppercase;">Stock</label>
                    <input type="number" name="stock" required value="{{ old('stock', $produit->stock) }}" 
                        style="width: 100%; padding: 14px; border-radius: 12px; border: 2px solid #e5e7eb; background: #f9fafb;">
                </div>
                <div style="flex: 1;">
                    <label style="font-size: 13px; font-weight: 700; display: block; margin-bottom: 8px; text-transform: uppercase;">Nouvelle Photo</label>
                    <input type="file" name="image" style="padding-top: 10px; width: 100%;">
                </div>
            </div>

            @if($produit->image)
            <div style="margin-bottom: 40px; padding: 15px; background: #fff7ed; border-radius: 16px; border: 1px dashed #fdba74; display: flex; align-items: center; gap: 15px;">
                <img src="{{ asset('storage/'.$produit->image) }}" style="width: 60px; h-60px; object-cover; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <div>
                    <p style="font-size: 11px; font-weight: 800; color: #c2410c; margin: 0; text-transform: uppercase;">Image actuelle</p>
                    <p style="font-size: 12px; color: #9a3412; margin: 0;">Elle sera conservée si vous n'en choisissez pas une nouvelle.</p>
                </div>
            </div>
            @endif

            <div style="margin-top: 40px; border-top: 2px solid #f3f4f6; padding-top: 30px;">
                <button type="submit" 
                    style="width: 100%; background-color: #2563eb; color: white; padding: 20px; border-radius: 16px; border: none; font-size: 18px; font-weight: 900; cursor: pointer; display: block; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.4); text-transform: uppercase;">
                    Mettre à jour le Burger
                </button>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="{{ route('produits.index') }}" style="color: #9ca3af; text-decoration: none; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
                        Annuler les modifications
                    </a>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection