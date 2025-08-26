<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class historique_achats extends Model
{
    use HasFactory;
    protected $table = 'historique_achats';

    protected $fillable = [
        'utilisateurID',
        'videoID',
        'statut',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateurID');
    }

    // Relation avec la table 'videos'
    public function video()
    {
        return $this->belongsTo(video::class, 'videoID');
    }
}
