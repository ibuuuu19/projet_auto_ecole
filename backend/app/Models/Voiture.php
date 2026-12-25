<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Voiture extends Model
{
    use HasFactory;

    protected $fillable = [
        'marque', 'modele', 'image', 'annee', 'kilometrage',
        'couleur', 'puissance', 'transmission', 'places',
        'immatriculation', 'carburant', 'statut', 'tarif_journalier',
        'description', 'etat_general', 'derniere_revision',
    ];

    // Relation avec les locations
    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    /**
     * Statut réel de la voiture :
     * - 'maintenance' si en maintenance
     * - 'louée' si une location active existe et contrat actif
     * - 'disponible' sinon
     */
    public function statutReel(): string
    {
        if ($this->statut === 'maintenance') {
            return 'maintenance';
        }

        $activeLocation = $this->locations()
            ->where('etat', 'en_cours')
            ->whereHas('contrat', fn($q) => $q->where('statut', 'actif'))
            ->whereDate('date_debut', '<=', now())
            ->whereDate('date_fin', '>=', now())
            ->first();

        return $activeLocation ? 'louée' : 'disponible';
    }
}
