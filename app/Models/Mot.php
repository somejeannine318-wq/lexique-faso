<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mot extends Model
{
    //colonnes que les formulaires ont le droit de remplir
    protected $fillable = ['langue_id', 'categorie_id', 'mot_francais', 'traduction', 'prononciation', 'exemple_phrase'];

    public function langue(){
        return $this->belongsTo(Langue::class);
    }

    public function categorie(){
        return $this->belongsTo(Categorie::class);
    }
    
}
