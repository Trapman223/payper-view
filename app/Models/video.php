<?php

namespace App\Models;

use App\Models\transaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class video extends Model
{
    use HasFactory;
    protected $table = 'video';
    protected $fillable = ['titre','description','courteDescription','url','categories','saison','prix','auteur','type','annee','statut'];
    public function transactions()
    {
        return $this->hasMany(transaction::class);
    }
}
