@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" style=" min-height: 100vh; font-family: sans-serif;">

  
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 900; color: #1e293b; margin: 0;">Liste des commandes</h1>
        
        <a href="{{ route('produits.index') }}" 
           style="background-color: #10b981 !important; color: white !important; padding: 12px 24px; border-radius: 10px; font-weight: bold; text-decoration: none; display: inline-block;">
           + Nouvelle commande
        </a>
    </div>

   
    @forelse($commandes as $commande)
        <div style="background: white; padding: 25px; margin-bottom: 25px; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
            
            <div style="margin-bottom: 15px; border-bottom: 1px solid #f3f4f6; padding-bottom: 10px;">
                <p style="margin: 0; color: #6b7280; font-size: 12px; font-weight: bold; text-transform: uppercase;">Commande passée le :</p>
                <p style="margin: 0; font-weight: bold; color: #1f2937; font-size: 16px;">
                    {{ $commande->created_at->format('d/m/Y à H:i') }}
                </p>
            </div>

            <p style="margin: 10px 0;"><strong>Total :</strong> <span style="font-size: 18px; font-weight: 900; color: #111827;">{{ number_format($commande->total, 0, ',', ' ') }} FCFA</span></p>
            
            <p style="margin: 10px 0;"><strong>Statut :</strong> 
                <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; 
                    {{ $commande->statut == 'en_attente' ? 'background: #fef3c7; color: #92400e;' : 'background: #dcfce7; color: #166534;' }}">
                    {{ str_replace('_', ' ', $commande->statut) }}
                </span>
            </p>

            <div style="margin-top: 20px; background: #f9fafb; padding: 15px; border-radius: 12px;">
                <strong style="display: block; margin-bottom: 10px; color: #4b5563; text-transform: uppercase; font-size: 11px;">Détails :</strong>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    @foreach($commande->produits as $produit)
                        <li style="padding: 8px 0; border-bottom: 1px dashed #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                            <span>
                                <strong style="color: #2563eb;">{{ $produit->pivot->quantite }}x</strong> {{ $produit->nom }}
                            </span>
                            <span style="color: #9ca3af; font-size: 13px;">
                                ({{ number_format($produit->pivot->prix, 0, ',', ' ') }} F / un)
                            </span>
                        </li>
                    @endforeach
                </ul>

           
                <div style="margin-top: 15px;">
                    @if($commande->statut == 'prete' || $commande->statut == 'payee')
                        <a href="{{ route('commandes.download_pdf', $commande->id) }}" 
                           style="background: #ef4444; color: white; padding: 10px 20px; border-radius: 8px; font-weight: bold; font-size: 11px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                            TÉLÉCHARGER MA FACTURE (PDF)
                        </a>
                    @else
                        <span style="color: #9ca3af; font-size: 12px; font-style: italic;">Facture disponible après préparation</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div style="text-align: center; padding: 50px; background: white; border-radius: 20px; color: #9ca3af; font-weight: bold; border: 1px solid #e2e8f0;">
            Aucune commande trouvée.
        </div>
    @endforelse
<div class="mt-4">
    {{ $commandes->links() }}
</div>
</div>
@endsection