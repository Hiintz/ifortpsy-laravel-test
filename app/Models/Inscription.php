<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Inscription extends Model
{
    /**
     * Les attributs qui peuvent être assignés en masse
     */
    protected $fillable = [
        'nom',
        'email', 
        'telephone',
        'date_inscription',
        'statut',
        'est_prioritaire'
    ];

    /**
     * Les attributs qui doivent être convertis en types natifs
     */
    protected $casts = [
        'date_inscription' => 'date',
        'est_prioritaire' => 'boolean',
    ];

    /**
     * Valeurs par défaut pour les attributs
     */
    protected $attributes = [
        'statut' => 'en-attente',
        'est_prioritaire' => false,
    ];

    /**
     * Scope pour filtrer par statut
     */
    public function scopeByStatut(Builder $query, ?string $statut): Builder
    {
        if ($statut) {
            return $query->where('statut', $statut);
        }
        return $query;
    }

    /**
     * Scope pour rechercher par nom ou email
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        return $query;
    }

    /**
     * Scope pour ordonner par priorité puis par date
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('est_prioritaire', 'desc')
                    ->orderBy('date_inscription', 'desc');
    }

    /**
     * Basculer le statut prioritaire
     */
    public function togglePriority(): void
    {
        $this->update(['est_prioritaire' => !$this->est_prioritaire]);
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLabelAttribute(): string
    {
        return match($this->statut) {
            'en-attente' => 'En attente de paiement',
            'validee' => 'Validée',
            'dossier-incomplet' => 'Dossier incomplet',
            'annulee' => 'Annulée',
            default => 'Inconnu'
        };
    }
}
