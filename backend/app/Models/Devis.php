<?php
// app/Models/Devis.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Str;

class Devis extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'client_id',
        'created_by',
        'user_id',
        'voiture_id',
        'date_debut',
        'date_fin',
        'type_devis',
        'methode_paiement',
        'tarif_journalier',
        'jours',
        'montant_total',
        'statut',
    ];

   

    /* RELATIONS */
    public function client()  { return $this->belongsTo(Client::class); }
    public function voiture() { return $this->belongsTo(Voiture::class); }
    public function location(){ return $this->hasOne(Location::class); }

    /* SCOPES */
    public function scopeConverti($query)
    {
        return $query->where('statut', 'converti');
    }

    public function contrat()
    {
        return $this->hasOne(Contrat::class);
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    /* ATTRIBUTS */
    public function getMontantTotalAttribute($value)
    {
        return $value ?? ($this->tarif_journalier * $this->jours);
    }

    public function getDateDebutFormattedAttribute()
    {
        return Carbon::parse($this->date_debut)->format('d/m/Y');
    }

    public function getDateFinFormattedAttribute()
    {
        return Carbon::parse($this->date_fin)->format('d/m/Y');
    }

        
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeDevisLabelAttribute()
    {
        return match($this->type_devis) {
            'location_jour' => 'Location à la journée',
            'location_mois' => 'Location au mois',
            'location_long_terme' => 'Location long terme',
            default => ucfirst($this->type_devis),
        };
    }

        protected static function booted()
    {
        static::creating(function ($devis) {
            if (empty($devis->reference)) {
                $devis->reference = 'DV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            }
        });

    }

}
