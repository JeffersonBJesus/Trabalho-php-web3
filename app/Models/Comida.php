<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Comida extends Model
{
     use HasUuids;
        public $incrementing = false; 

    protected $keyType = 'string'; 
    protected $fillable = [
    'nome',
    'ingredientes',
    'tempo_preparo_minutos',
    'custo_estimado',
    'eh_vegetariana',
    ];
}
