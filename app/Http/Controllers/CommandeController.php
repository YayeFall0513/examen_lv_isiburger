<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Http\Request;
use App\Mail\FactureCommande;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Notifications\NouvelleCommande;

class CommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Liste pour le gestionnaire
    public function indexGestionnaire()
    {
        $commandes = Commande::with('user', 'produits')->latest()->paginate(8);
        return view('gestionnaire.commandes.index', compact('commandes'));
    }

// Mise à jour du statut
    public function updateStatus(Request $request, Commande $commande)
    {
        //Une commande ne peut être payée qu’une seule fois.
        if ($commande->statut === 'payee') {
            return back()->with('error', "Cette commande a déjà été réglée. Le statut ne peut plus être modifié.");
        }

        $newStatus = $request->statut;
    
        $message = "Le statut a été mis à jour : " . strtoupper($newStatus);

        // 1. Logique pour le statut "Prête" (Envoi email + PDF)
        if ($newStatus === 'prete') {
            $pdf = Pdf::loadView('emails.notification', compact('commande'));
            Mail::to($commande->user->email)->send(new FactureCommande($commande, $pdf->output()));
            
            //message spécifique pour l'email
            $message = "L'e-mail a été envoyé avec succès au client !";
        }

        // 2. Logique pour le statut "Payée" (Enregistrement de la date et du montant)
        if ($newStatus === 'payee') {
            $commande->date_paiement = now();
            $commande->montant_paye = $commande->total; // Enregistrement du montant (espèces)
            
            $message = "Paiement enregistré avec succès. La commande est clôturée.";
        }

        // Sauvegarde des modifications
        $commande->statut = $newStatus;
        $commande->save();

        // Retour avec le message personnalisé
        return back()->with('success', $message);

    }


    public function downloadPDF(Commande $commande)
    {
        // on vérifie que le client ne télécharge pas la facture d'un autre
        if (auth()->id() !== $commande->user_id) {
            abort(403, "Vous n'êtes pas autorisé à accéder à cette facture.");
        }

        $pdf = Pdf::loadView('emails.notification', compact('commande'));

        return $pdf->download('facture-isiburger-' . $commande->id . '.pdf');
    }

    public function index()
    {
       $commandes = Commande::with('produits')->latest()->paginate(3);
       return view('commandes.commande', compact('commandes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produits = Produit::where('is_active', true)->get();
        return view('commandes.create', compact('produits'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Vérifier si des produits ont été envoyés
        if (!$request->produits || empty(array_filter($request->produits))) {
            return back()->with('error', 'Veuillez sélectionner au moins un burger.');
        }

        $commande = new Commande(); 
        $commande->user_id = auth()->id();
        $commande->statut = 'en_attente';
        $commande->save();

        $total = 0;

        foreach ($request->produits as $produit_id => $quantite) {
            if ($quantite > 0) {
                $produit = Produit::find($produit_id);

                if ($produit->stock < $quantite) {
                    $commande->delete(); 
                    return back()->with('error', "Désolé, il ne reste que {$produit->stock}  pour {$produit->nom}.");
                }

                // MISE À JOUR DU STOCK 
                $produit->stock -= $quantite;
                $produit->save();

                // Enregistrement dans la table pivot
                $commande->produits()->attach($produit_id, [
                    'quantite' => $quantite,
                    'prix' => $produit->prix
                ]);

                $total += $produit->prix * $quantite;
            }
        }

        $commande->total = $total;
        $commande->save();

       
        $gestionnaire = User::where('role', 'gestionnaire')->first();

        if ($gestionnaire) {
            $gestionnaire->notify(new NouvelleCommande($commande));
        }

        return redirect()->route('commandes.index')
            ->with('success', 'Votre commande a été passée avec succès !');
    }
    /**
     * Display the specified resource.
     */
    public function show(Commande $commande)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Commande $commande)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Commande $commande)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Commande $commande)
    {
        //
    }
}
