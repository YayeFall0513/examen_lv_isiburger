@extends('layouts.app')

@section('content')
<div style="min-height: 80vh; display: flex; align-items: center; background: #fff;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-100">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 40px;">
            
          
            <div style="flex: 1; min-width: 300px;">
                <h1 style="font-size: 64px; font-weight: 900; color: #1e293b; line-height: 1.1; margin-bottom: 20px;">
                    Le meilleur <span style="color: #10b981;">Burger</span> de Dakar livré chez vous.
                </h1>
                <p style="font-size: 18px; color: #64748b; margin-bottom: 35px; max-width: 500px;">
                    Découvrez nos recettes artisanales préparées avec amour et des produits frais. Rapidité, qualité et gourmandise garanties.
                </p>
                
                <div style="display: flex; gap: 15px;">
                    <a href="{{ route('produits.index') }}" 
                       style="background: #10b981; color: white; padding: 18px 35px; border-radius: 12px; font-weight: 800; text-decoration: none; font-size: 18px; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);">
                        Commander maintenant 🍔
                    </a>
                </div>
            </div>

            <div style="flex: 1; min-width: 300px; text-align: center;">
                <img src="{{ asset('images/logo_isi_burger.png') }}" 
                     alt="ISI Burger Hero" 
                     style="width: 100%; max-width: 500px; filter: drop-shadow(0 20px 30px rgba(0,0,0,0.1));">
            </div>

        </div>
    </div>
</div>

<div style="background: #f8fafc; py-20;">
    <div class="max-w-7xl mx-auto px-4 py-16">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; text-align: center;">
            <div>
                <div style="font-size: 40px; margin-bottom: 10px;">🚀</div>
                <h3 style="font-weight: 800; color: #1e293b;">Livraison Rapide</h3>
                <p style="color: #64748b;">En moins de 30 minutes à votre porte.</p>
            </div>
            <div>
                <div style="font-size: 40px; margin-bottom: 10px;">🥩</div>
                <h3 style="font-weight: 800; color: #1e293b;">Produits Frais</h3>
                <p style="color: #64748b;">Viande 100% locale et légumes du jour.</p>
            </div>
            <div>
                <div style="font-size: 40px; margin-bottom: 10px;">💎</div>
                <h3 style="font-weight: 800; color: #1e293b;">Qualité ISI</h3>
                <p style="color: #64748b;">Le savoir-faire reconnu de l'école ISI.</p>
            </div>
        </div>
    </div>
</div>
@endsection