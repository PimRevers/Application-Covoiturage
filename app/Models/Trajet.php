<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
    protected $fillable = [
        'date_time_depart',
        'date_time_arrivee'
    ];

    public function voiture() {
        return $this->belongsTo(Voiture::class);
    }

    public function campusDepart() {
        return $this->belongsTo(Campuse::class);
    }

    public function campusArrivee(){
        return $this->belongsTo(Campuse::class);
    }

    public function employes() {
        return $this->hasMany(Employe::class, 'est_passager', 'trajet_id', 'employe_id');
    }
}