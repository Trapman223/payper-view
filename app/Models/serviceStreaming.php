<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class serviceStreaming extends Model
{
    use HasFactory;
    protected $table = 'service_streaming';

    protected $fillable = [

        'videoData',
        'episode',
        'statut',
    ];
}
