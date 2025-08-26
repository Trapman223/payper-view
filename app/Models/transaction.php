<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class transaction extends Model
{
    use HasFactory;

    protected $table = 'transaction';

    protected $fillable = [
        'montant',
        'utilisateur_id',
        'video_id',
        'statut',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    // Relation avec la table 'videos'
    public function video()
    {
        return $this->belongsTo(video::class, 'video_id');
    }

    public static function sommeVentesParCategorieEtMois()
    {
        return self::select(
            DB::raw('YEAR(transaction.created_at) as annee'),
            DB::raw('MONTH(transaction.created_at) as mois'),
            'video.categorie',
            DB::raw('SUM(transaction.montant) as total_ventes')
        )
        ->join('video', 'transaction.video_id', '=', 'video.id')
        ->groupBy(DB::raw('YEAR(transaction.created_at)'), DB::raw('MONTH(transaction.created_at)'), 'video.categorie')
        ->orderBy(DB::raw('YEAR(transaction.created_at)'))
        ->orderBy(DB::raw('MONTH(transaction.created_at)'))
        ->orderBy('video.categorie')
        ->get();

    }
}
