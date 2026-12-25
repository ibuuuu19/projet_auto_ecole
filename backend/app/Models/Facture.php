<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'client_id',
        'created_by',
        'client_nom',
        'client_telephone',
        'date_facture',
        'mode_paiement',
        'statut',
        'montant_total',
    ];

    protected function casts(): array
    {
        return [
            'date_facture' => 'date',
            'montant_total' => 'decimal:2',
        ];
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lignes()
    {
        return $this->hasMany(FactureLigne::class);
    }
}
