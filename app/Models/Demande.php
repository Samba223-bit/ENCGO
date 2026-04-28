<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $table = 'demandes';

    protected $fillable = [
        'utilisateur_id', 'date', 'statut', 'motif', 'service_id', 'date_decision'
    ];

    protected $casts = [
        'date' => 'datetime',
        'date_decision' => 'datetime',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function lignes()
    {
        return $this->hasMany(LigneDemande::class, 'demande_id');
    }
}