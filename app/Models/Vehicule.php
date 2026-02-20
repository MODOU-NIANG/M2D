<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vehicule extends Model
{
    protected $fillable = [
        'numero_plaque',
        'marque',
        'modele',
        'couleur',
        'image',
       
       'prix_journalier',
    ];

     public function locations()
    {
        return $this->hasMany(Location::class);
    }
}
