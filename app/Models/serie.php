<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class serie extends Model
{
    use HasFactory;
    protected $table='serie';
    protected $fillable = [
          'pathImage',
          'titre',
          'description',
          'courteDescription',
          'videoID',
          'episode',
          'dure',
          'statut'
    ];
    public function video()
    {
        return $this->belongsTo(video::class, 'videoID');
    }
}
