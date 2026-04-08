<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NouvelleCommande extends Notification
{
    use Queueable;

    protected $commande;

    // On passe la commande à la notification pour récupérer les infos (prix, client)
    public function __construct($commande)
    {
        $this->commande = $commande;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'commande_id' => $this->commande->id,
            'client' => auth()->user()->name, // Le nom du client qui vient de commander
            'montant' => $this->commande->total,
            'message' => "Nouvelle commande de " . number_format($this->commande->total, 0, ',', ' ') . " FCFA",
        ];
    }
}