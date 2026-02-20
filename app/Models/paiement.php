<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class paiement extends Model
{
    protected $fillable = [
        'location_id',
        'montant',
        'methode',
        'statut',
        'reference',
    ];

    public function location () 
    {
        return $this->BelongsTo(location::class);
    }

    
}
