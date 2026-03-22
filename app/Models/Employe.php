<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{

    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email'
    ];

    public function voitures() {
        return $this->hasMany(Voiture::class);
    }

    public function trajets() {
        return $this->hasMany(Trajet::class, 'est_passager', 'employe_id', 'trajet_id');
    }

    public function campuses() {
        return $this->belongsToMany(Campuse::class, 'frequente', 'employe_id', 'campuse_id');
    }

    /**
     * Compter toutes les voitures associées à cet employé.
     */
    public function compterVoitures(): int
    {
        return $this->voitures()->count();
    }

    /**
     * Vérifier si l'employé possède une/des voiture(s) appartenant à un modèle particulier.
     */
    public function possedeModele(string $modele): bool
    {
        return $this->voitures()->where('modele', $modele)->exists();
    }

    /**
     * Retourner un statut à l'employé en fonction du nombre de voitures qu'il possède :
     * - "Pas conducteur" si aucune voiture
     * - "Conducteur" si exactement une voiture
     * - "Conducteur très actif" si plusieurs voitures
     */
    public function getStatut(): string
    {
        $count = $this->voitures()->count();

        if ($count === 0) {
            return 'Pas conducteur';
        } elseif ($count === 1) {
            return 'Conducteur';
        } else {
            return 'Conducteur très actif';
        }
    }
}