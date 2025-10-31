<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categorie;

class Produit extends Model
{
    protected $fillable = ['libelle', 'description', 'categorie_id'];

    /**
     * Un produit appartient à une seule catégorie
     * Relation One-to-Many (inverse)
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

}
