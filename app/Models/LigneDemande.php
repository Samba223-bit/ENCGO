<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneDemande extends Model
{
    protected $table = 'lignes_demandes';

    protected $fillable = ['demande_id', 'article_id', 'quantite_demandee', 'observation'];

    public function demande()
    {
        return $this->belongsTo(Demande::class, 'demande_id');
    }

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}