<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'numero',
        'date_commande',
        'fournisseur',
        'produit',
        'designation',
        'quantite',
        'unite',
        'prix_unitaire',
        'montant_total',
        'date_livraison',
        'statut',
    ];
}