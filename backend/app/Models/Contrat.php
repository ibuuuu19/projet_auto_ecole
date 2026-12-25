<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Client;
use App\Models\Voiture;
use App\Models\Location;
use App\Models\AlerteContrat;

class Contrat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'devis_id', 
        'created_by',
        'client_id',
        'voiture_id',
        'reference',
        'tarif_journalier',
        'jours',
        'date_debut',
        'date_fin',
        'type_contrat',
        'montant_total',
        'montant_encaisse',
        'statut',
        
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin'   => 'datetime',
    ];

    /* ================= RELATIONS ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function voiture()
    {
        return $this->belongsTo(Voiture::class);
    }

    public function devis()
    {
        return $this->belongsTo(Devis::class);
    }

    // ✅ Relation vers la location principale (un contrat = une location)
    public function location()
    {
        return $this->hasOne(Location::class, 'contrat_id');
    }

    // Relation avec les alertes
    public function alertes()
    {
        return $this->hasMany(AlerteContrat::class);
    }

    /* ================= EVENTS ================= */

    protected static function booted()
    {
        static::deleting(function ($contrat) {
            if ($contrat->voiture) {
                $contrat->voiture->update(['statut' => 'disponible']);
            }
        });
    }

    /* ================= ATTRIBUTES ================= */

    public function getDateDebutFormattedAttribute()
    {
        return Carbon::parse($this->date_debut)->format('d/m/Y');
    }

    public function getDateFinFormattedAttribute()
    {
        return Carbon::parse($this->date_fin)->format('d/m/Y');
    }

    /* ================= SCOPES ================= */

    // Contrats actifs : location en cours et date actuelle entre date_debut et date_fin
   /* ================= SCOPES ================= */

    public function scopeActifs($query)
    {
        $today = Carbon::today();

        return $query->whereHas('location', function ($q) use ($today) {
            $q->where('etat', 'en_cours')
            ->whereDate('date_debut', '<=', $today)
            ->whereDate('date_fin', '>=', $today);
        });
    }

    public function scopeTermines($query)
    {
        $today = Carbon::today();

        return $query->whereHas('location', function ($q) use ($today) {
            $q->where(function ($sub) use ($today) {
                $sub->where('etat', 'terminée')
                    ->orWhere(function ($sub2) use ($today) {
                        $sub2->where('etat', 'en_cours')
                            ->whereDate('date_fin', '<', $today);
                    });
            });
        });
    }

/* ================= STATUT REEL ================= */

    public function statutReel(): string
    {
        $location = $this->location;

        if (!$location) {
            return 'inactif';
        }

        $now = now();

        // terminée manuellement
        if ($location->etat === 'terminée') {
            return 'terminé';
        }

        // dates normalisées (évite bug 00:00:00)
        $debut = Carbon::parse($location->date_debut)->startOfDay();
        $fin   = Carbon::parse($location->date_fin)->endOfDay();

        if ($location->etat === 'en_cours' && $now->between($debut, $fin, true)) {
            return 'actif';
        }

        if ($location->etat === 'en_cours' && $now->gt($fin)) {
            return 'terminé';
        }

        return 'inactif';
    }


}
