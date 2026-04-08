@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-10">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <h1 class="text-3xl md:text-4xl font-black text-gray-800 tracking-tight text-center">
        Tableau de Bord Gestionnaire 👨‍🍳
    </h1>
        <div class="flex gap-2">
            <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full">Total: {{ $commandes->total() }} commandes</span>
        </div>
    </div>

    @if(session('success'))
        <script>
            Swal.fire({
                title: 'Succès !',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#e63946'
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                title: 'Erreur',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonText: 'Fermer'
            });
        </script>
    @endif

    <div class="bg-white shadow-2xl rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-900 text-white text-center">
                    <tr>
                        <th class="px-4 py-4 text-xs font-bold uppercase tracking-wider">Date</th>
                        <th class="px-4 py-4 text-xs font-bold uppercase tracking-wider text-left">Client</th>
                        <th class="px-4 py-4 text-xs font-bold uppercase tracking-wider">Total</th>
                        <th class="px-4 py-4 text-xs font-bold uppercase tracking-wider">Statut Actuel</th>
                        <th class="px-4 py-4 text-xs font-bold uppercase tracking-wider">Modifier Statut</th>
                        <th class="px-4 py-4 text-xs font-bold uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach($commandes as $commande)
                    <tr class="hover:bg-gray-50 transition-colors text-center">
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $commande->created_at->format('d/m H:i') }}
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-left">
                            {{ $commande->user?->name ?? 'Anonyme' }}
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap font-black text-gray-800">
                            {{ number_format($commande->total, 0) }} F
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase 
                                {{ $commande->statut == 'annulee' ? 'bg-red-100 text-red-600' : ($commande->statut == 'payee' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600') }}">
                                {{ str_replace('_', ' ', $commande->statut) }}
                            </span>
                        </td>
                        
                        <td class="px-4 py-4 whitespace-nowrap">
                            @if($commande->statut !== 'payee' && $commande->statut !== 'annulee')
                                <form action="{{ route('commandes.updateStatus', $commande->id) }}" method="POST" class="flex items-center justify-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="statut" class="text-xs border-gray-300 rounded-lg p-1 focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                                        <option value="en_attente" {{ $commande->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="en_preparation" {{ $commande->statut == 'en_preparation' ? 'selected' : '' }}>En préparation</option>
                                        <option value="prete" {{ $commande->statut == 'prete' ? 'selected' : '' }}>Prête (PDF)</option>
                                        <option value="payee">Payer (Espèces)</option>
                                    </select>
                                    <button type="submit" class="bg-gray-800 text-white px-3 py-1 rounded-md text-[10px] font-bold hover:bg-black transition">OK</button>
                                </form>
                            @elseif($commande->statut === 'payee')
                               <span class="text-xs text-green-600 font-bold">
                                    ✅ Encaissé le {{ $commande->date_paiement ? \Carbon\Carbon::parse($commande->date_paiement)->format('d/m') : '...' }}
                                </span>
                            @else
                                <span class="text-xs text-red-400 italic">Commande annulée</span>
                            @endif
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap text-right space-x-2">
                            @if($commande->statut !== 'annulee' && $commande->statut !== 'payee')
                                <form action="{{ route('commandes.updateStatus', $commande->id) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="statut" value="annulee">
                                    <button type="submit" onclick="return confirm('Annuler cette commande ?')" 
                                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded text-xs transition">
                                        Annuler
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-8">
        {{ $commandes->links() }}
    </div>
</div>
@endsection