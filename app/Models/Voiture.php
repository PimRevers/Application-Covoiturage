<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voiture extends Model
{

    use HasFactory;

    protected $fillable = [
        'modele',
        'nbr_places',
        'employe_id'
    ];

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'employe_id');
    }

    public function trajets() {
        return $this->hasMany(Trajet::class);
    }
}