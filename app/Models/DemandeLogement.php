<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeLogement extends Model
{
    protected $table = 'demandes_logements';
    
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'commune',
        'niveau',
        'faculte',
        'departement',
        'famille_dakar',
        'lieu_famille',
        'est_loge',
        'commentaire',
        'statut',
        'notes_admin'
    ];

    protected $casts = [
        'famille_dakar' => 'boolean',
        'est_loge' => 'boolean'
    ];

    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }
}