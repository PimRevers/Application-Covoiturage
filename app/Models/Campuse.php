<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campuse extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'adresse',
        'type'
    ];

    public function trajetsDepart() {
        return $this->belongsToMany(Trajet::class);
    }

    public function trajetsArrivee() {
        return $this->belongsToMany(Trajet::class);
    }

    public function employes() {
        return $this->belongsToMany(Employe::class, 'frequente');
    }
}