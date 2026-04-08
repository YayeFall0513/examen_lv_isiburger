<?php

namespace App\Http\Controllers;
use App\Models\Commande;
use Illuminate\Http\Request;
 
class DashboardController extends Controller
{
    public function index() 
    {
        $user = auth()->user();

        // On récupère les notifications non lues avant de les marquer comme lues
        $notifications = $user->unreadNotifications;
        
        // On les marque comme lues immédiatement en base de données
        $user->unreadNotifications->markAsRead();

        // STATISTIQUES 
        $commandesEnCours = Commande::whereIn('statut', ['en_attente', 'en_preparation'])->count();
        $commandesValidees = Commande::whereIn('statut', ['prete', 'payee'])->count();
        $recetteJour = Commande::where('statut', 'payee')->whereDate('created_at', now())->sum('total');

        // Graphique des mois 
        $commandesParMois = Commande::selectRaw('count(id) as total, extract(month from created_at) as mois')
            ->whereYear('created_at', date('Y'))
            ->groupBy('mois')->orderBy('mois')
            ->pluck('total', 'mois')->all();

        $chartOrdersData = [];
        for ($i = 1; $i <= 12; $i++) { 
            $chartOrdersData[] = $commandesParMois[$i] ?? 0; 
        }

        // Top 5 des Burgers 
        $categoriesData = \DB::table('commande_produit')
            ->join('produits', 'commande_produit.produit_id', '=', 'produits.id')
            ->select('produits.nom as label', \DB::raw('count(*) as value'))
            ->groupBy('produits.nom')->orderBy('value', 'desc')->limit(5)->get();

        // On envoie tout à la vue, y compris les notifications
        return view('dashboard', compact(
            'commandesEnCours', 
            'commandesValidees', 
            'recetteJour', 
            'chartOrdersData', 
            'categoriesData',
            'notifications' 
        ));
    }
}
