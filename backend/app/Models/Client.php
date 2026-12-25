<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Contrat;
use App\Models\Location;
use App\Models\AlerteContrat;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;
      protected $fillable = [
        'nom',
        'email',
        'telephone',
        'piece_identite',
        'date_naissance',
        'lieu_naissance',
        'user_id',
    ];

    public function contrats()
    {
        return $this->hasMany(Contrat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function codeExerciseAttempts()
    {
        return $this->hasMany(CodeExerciseAttempt::class);
    }
    
    public function locations()
    {
        return $this->hasManyThrough(Location::class, Contrat::class);
    } 
    
     public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function alertesContrats()
    {
        return $this->hasManyThrough(AlerteContrat::class, Contrat::class);
    }
    /**
     * Relation Many-to-Many pour les voitures favorites du client.
     * Cette relation permet de compter et d'accéder aux voitures favorites.
     * * NOTE: Elle suppose l'existence d'une table pivot dans la base de données, 
     * généralement nommée 'favorites' (ou 'client_voiture') avec les colonnes 
     * 'client_id' et 'voiture_id'.
     */
    public function favoris()
    {
        return $this->belongsToMany(
            Voiture::class,
            'favoris'
        )->withTimestamps();
    }
     
        // app/Models/Client.php

    public function getAvatarUrlAttribute()
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : asset('images/default-avatar.png');
    }

    
    public function storeClient(Request $request)
    {
        // Validation des champs
        $validatedData = $request->validate([
            'nom'            => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'piece_identite' => 'required|string|max:50',
            'date_naissance' => 'required|date',
            'telephone'      => 'nullable|string|max:20',
            'lieu_naissance' => 'nullable|string|max:255',
        ]);

        // On utilise updateOrCreate pour éviter le conflit UNIQUE sur email
        $client = Client::updateOrCreate(
            ['email' => $validatedData['email']], // clé UNIQUE
            [
                'nom'            => $validatedData['nom'],
                'piece_identite' => $validatedData['piece_identite'],
                'date_naissance' => Carbon::parse($validatedData['date_naissance']),
                'telephone'      => $validatedData['telephone'] ?? null,
                'lieu_naissance' => $validatedData['lieu_naissance'] ?? null,
            ]
        );

        return redirect()->route('clients.index')
                        ->with('success', "Client {$client->nom} enregistré avec succès !");
    }


}
?>
