<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemandeLogement extends Model
{
    protected $table = 'demandes_logements';
    
    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'telephone',
        'email',
        'commune',
        'niveau',
        'faculte',
        'departement',
        'budget_range',
        'preferred_area',
        'famille_dakar',
        'lieu_famille',
        'est_loge',
        'commentaire',
        'status',
        'statut',
        'notes_admin',
        'notes'
    ];

    protected $casts = [
        'famille_dakar' => 'boolean',
        'est_loge' => 'boolean'
    ];

    /**
     * Relationship with User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Alias for student relationship
     */
    public function student(): BelongsTo
    {
        return $this->user();
    }

    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }
}