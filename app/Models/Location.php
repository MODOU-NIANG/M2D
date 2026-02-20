<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Location extends Model
{
    protected $fillable = [
        'date_debut',
        'date_fin',
        'prix_location',
        'client_id',
        'vehicule_id',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class, 'vehicule_id');
    }

    public static function vehiculeDejaLoue($vehiculeId, $dateDebut, $dateFin)
{
    return self::where('vehicule_id', $vehiculeId)
        ->where(function ($query) use ($dateDebut, $dateFin) {
            $query->whereBetween('date_debut', [$dateDebut, $dateFin])
                  ->orWhereBetween('date_fin', [$dateDebut, $dateFin])
                  ->orWhere(function ($q) use ($dateDebut, $dateFin) {
                      $q->where('date_debut', '<=', $dateDebut)
                        ->where('date_fin', '>=', $dateFin);
                  });
        })
        ->exists();
}

public function paiement(){
    return $this->hasMany(paiement::class);
}

}
