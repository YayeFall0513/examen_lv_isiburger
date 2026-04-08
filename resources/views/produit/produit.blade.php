@extends('layouts.app')

@section('content')

    @if(session('success'))
    <div id="flash-message" 
        style="position: fixed; top: 100px; right: 30px; z-index: 9999; 
                background: #dcfce7; border-left: 5px solid #166534; color: #166534; 
                padding: 16px 24px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
                display: flex; align-items: center; gap: 12px; font-weight: 700;
                animation: slideIn 0.5s ease-out;">
        
        <span style="font-size: 20px;">✅</span>
        <span>{{ session('success') }}</span>

        <button onclick="this.parentElement.style.display='none'" 
                style="background: none; border: none; color: #166534; cursor: pointer; font-size: 18px; margin-left: 10px;">
            &times;
        </button>
    </div>

    <style>
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    </style>

    <script>
        // Le message disparaît automatiquement après 4 secondes
        setTimeout(() => {
            const msg = document.getElementById('flash-message');
            if(msg) msg.style.display = 'none';
        }, 4000);
    </script>
    @endif

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" style="font-family: sans-serif;">
    <div class="mb-6 p-4 bg-gray-100 rounded-lg">
    <form id="filter-form" action="{{ route('produits.index') }}" method="GET" class="flex flex-wrap items-center gap-x-8 gap-y-4">
        
      
        <div class="flex items-center" style="display: flex !important; align-items: center !important;">
            <label for="search" class="font-bold text-gray-600 uppercase text-xs mr-3 mb-0" style="margin-bottom: 0 !important;">
                Recherche :
            </label>
            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                   placeholder="Nom du burger..." 
                   class="m-0 border-gray-300 rounded-md shadow-sm focus:ring-green-500 h-10"
                   style="height: 40px !important;">
        </div>

    
        <div class="flex items-center" style="display: flex !important; align-items: center !important;">
            <label for="prix_max" class="font-bold text-gray-600 uppercase text-xs mr-3 mb-0" style="margin-bottom: 0 !important;">
                Prix :
            </label>
            <input type="number" name="prix_max" id="prix_max" value="{{ request('prix_max') }}" 
                   placeholder="FCFA" 
                   class="m-0 border-gray-300 rounded-md shadow-sm focus:ring-green-500 h-10"
                   style="height: 40px !important; width: 120px;">
        </div>

   
        <a href="{{ route('produits.index') }}" class="text-gray-600 hover:text-red-500 text-sm font-medium">
            Effacer les filtres
        </a>
    </form>
</div>
   
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <h1 style="font-size: 32px; font-weight: 900; color: #1e293b; margin: 0;">Nos Burgers 🍔</h1>
        
        @can('access-gestionnaire') 
            <a href="{{ route('produits.create') }}" 
            style="background: #2563eb; color: white; padding: 12px 25px; border-radius: 12px; font-weight: bold; text-decoration: none; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); font-size: 14px;">
                + Ajouter un burger
            </a>
        @endcan
    </div>


    <div style="display: flex; flex-direction: column; gap: 15px;">
        
   
        <div style="display: flex; align-items: center; padding: 0 25px; color: #64748b; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">
            <div style="width: 100px;">Visuel</div>
            <div style="width: 350px;">Produit & Description</div>
            <div style="width: 150px; text-align: center;">Prix</div>
            <div style="width: 200px; text-align: center;">Disponibilité</div>
            @can('access-gestionnaire')
                <div style="flex-grow: 1; text-align: center;">ACTIONS DE GESTION</div>
            @endcan
        </div>

        @forelse($produits as $produit)
        <div style="width: 1300px; display: flex; align-items: center; background: white; padding: 15px 25px; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
            
         
            <div style="width: 100px; flex-shrink: 0;">
                @if($produit->image)
                    <img src="{{ asset('storage/' . $produit->image) }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 12px;">
                @else
                    <div style="width: 70px; height: 70px; background: #f1f5f9; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 25px;">🍔</div>
                @endif
            </div>

      
            <div style="width: 350px; flex-shrink: 0; padding-right: 20px; box-sizing: border-box;">
                <div style="font-size: 17px; font-weight: 800; color: #1e293b; text-transform: uppercase;">{{ $produit->nom }}</div>
                <div style="font-size: 13px; color: #94a3b8; font-style: italic; margin-top: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    "{{ $produit->description ?? 'Aucune description' }}"
                </div>
            </div>

       
            <div style="width: 150px; flex-shrink: 0; text-align: center; font-size: 18px; font-weight: 900; color: #2563eb;">
                {{ number_format($produit->prix, 0) }} F
            </div>

            <div style="width: 200px; flex-shrink: 0; text-align: center;">
                <span style="display: inline-block; min-width: 120px; padding: 6px 0; border-radius: 8px; font-size: 11px; font-weight: 900; {{ $produit->stock > 0 ? 'background: #dcfce7; color: #166534;' : 'background: #fee2e2; color: #991b1b;' }}">
                    {{ $produit->stock > 0 ? $produit->stock . ' DISPONIBLES' : 'RUPTURE STOCK' }}
                </span>
            </div>

          
            <div style="flex-grow: 1; display: flex; align-items: center; justify-content: center; gap: 10px;">
                @can('access-gestionnaire')
                    <a href="{{ route('produits.edit', $produit->id) }}" 
                       style="background: #f1f5f9; color: #4f46e5; padding: 8px 12px; border-radius: 10px; font-weight: 800; font-size: 10px; text-decoration: none; border: 1px solid #e2e8f0;">
                        MODIFIER
                    </a>

                    <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" style="margin: 0;">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer ?')" 
                                style="background: #fff5f5; color: #ef4444; padding: 8px 12px; border-radius: 10px; font-weight: 800; font-size: 10px; border: 1px solid #fee2e2; cursor: pointer;">
                            SUPPRIMER
                        </button>
                    </form>
                       <form action="{{ route('produits.archive', $produit) }}" method="POST" style="margin: 0; display: inline-block;">
            @csrf @method('PATCH')
            <button type="submit" 
                    style="padding: 10px 15px; border-radius: 10px; font-weight: 800; font-size: 11px; border: 1px solid #e2e8f0; cursor: pointer; background: white;"
                    class="{{ $produit->is_archived ? 'text-green-600' : 'text-orange-600' }}">
                {{ $produit->is_archived ? 'Restaurer' : 'Archiver' }}
            </button>
        </form>
                @endcan

                @if($produit->stock > 0)
                    <a href="{{ route('produits.show', $produit->id) }}" 
                       style="background: #10b981; color: white; padding: 8px 15px; border-radius: 10px; font-weight: 800; font-size: 10px; text-decoration: none;">
                        COMMANDER
                    </a>
                @else
                    <span style="background: #e2e8f0; color: #94a3b8; padding: 8px 15px; border-radius: 10px; font-weight: 800; font-size: 10px;">ÉPUISÉ</span>
                @endif
            </div>
        </div>
        @empty
            <div style="padding: 50px; text-align: center; background: white; border-radius: 20px; color: #94a3b8; font-weight: bold;">Aucun burger trouvé...</div>
        @endforelse
    </div>
    </div>
    <script>
        const form = document.getElementById('filter-form');
        const searchInput = document.getElementById('search');
        const priceInput = document.getElementById('prix_max');

        let typingTimer;
        const doneTypingInterval = 700; // On attend 0.7 seconde après la fin de la frappe

        function performSearch() {
            form.submit();
        }

        // Pour le texte
        searchInput.addEventListener('input', () => {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(performSearch, doneTypingInterval);
        });

        // Pour le prix (clavier ET flèches)
        priceInput.addEventListener('input', () => {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(performSearch, doneTypingInterval);
        });
    </script>
@endsection