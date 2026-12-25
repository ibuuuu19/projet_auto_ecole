<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlerteContrat extends Model
{
    use HasFactory;

    protected $fillable = [
        'contrat_id',
        'type_alerte', // expiration, retard
        'date_alerte',
        'message',   // ✅ OBLIGATOIRE
        'status',
        'envoyee_le',
    ];

    protected $casts = [
        'envoyee_le' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /* ================= RELATIONS ================= */

    public function contrat(): BelongsTo
    {
        return $this->belongsTo(Contrat::class);
    }

    public function isEnvoyee(): bool
    {
        return !is_null($this->envoyee_le);
    }

    public function locations()
    {
        return $this->hasManyThrough(Location::class, Contrat::class, 'id', 'contrat_id', 'contrat_id', 'id');
    }   
}
