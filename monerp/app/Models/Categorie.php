<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produit;
class Categorie extends Model
{
    protected $fillable = ['libelle'];
    /**
     * Une catégorie possède plusieurs produits
     */
    public function produits()
    {
        return $this->hasMany(Produit::class);
    }

}
