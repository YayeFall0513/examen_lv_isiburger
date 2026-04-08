<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Carbon\Carbon;
class Commande extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function produits()
    {
        return $this->belongsToMany(Produit::class)
                    ->withPivot('quantite', 'prix')
                    ->withTimestamps();
    }

    protected $casts = [
    'date_paiement' => 'datetime',
    'created_at' => 'datetime',
    ];

    // Force la conversion de la timezone pour l'affichage (JSON et Blade)
    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->setTimezone(new \DateTimeZone('Africa/Dakar'))->format('Y-m-d H:i:s');
    }
}
