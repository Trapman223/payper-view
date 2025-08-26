<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class servicePaiement extends Model
{
    use HasFactory;
    protected $table = 'service_paiement';

    protected $fillable = [
        'nom',
        'statut',
    ];
}
