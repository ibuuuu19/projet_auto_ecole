<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'contrat_id', 
        'voiture_id',
        'date_debut',
        'date_fin',
        'tarif_journalier',
        'jours',
        'montant_total',
        'etat',
    ];

    protected $attributes = [
        'etat' => 'en_cours',
    ];

    protected $casts = [
    'date_debut' => 'datetime',
    'date_fin'   => 'datetime',
    'tarif_journalier' => 'float',
    'jours' => 'integer',
    'montant_total' => 'float',
   ];

    

    // Relation avec le contrat
    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }

    // Relation avec la voiture
    public function voiture()
    {
        return $this->belongsTo(Voiture::class);
    }

    // Vérifie si la location est active aujourd'hui
    public function isActive(): bool
    {
        $now = now();
        $debut = Carbon::parse($this->date_debut)->startOfDay();
        $fin = Carbon::parse($this->date_fin)->endOfDay();

        return $this->etat === 'en_cours'
            && $now->between($debut, $fin, true);
    }


      // Location.php
    public function scopeTerminee($q)
    {
        return $q->where('etat', 'terminée');
    }

    public function scopeEncaisseeDansPeriode($q, $startDate)
    {
        return $q->terminee()
                ->whereDate('date_fin', '>=', $startDate);
    }

    protected static function booted()
    {
        static::saving(function ($location) {
            $dateFin = $location->date_fin ? Carbon::parse($location->date_fin)->endOfDay() : null;

            if ($dateFin && $dateFin->lt(now()) && $location->etat === 'en_cours') {
                $location->etat = 'terminée';
            }
        });
    }



}
