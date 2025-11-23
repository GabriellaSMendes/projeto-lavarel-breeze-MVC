<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Animal extends Model
{
    use HasUuids; //para gerar uuid

    public $incrementing = false;//desativa o autoincremento
    protected $keyType = 'string';//define a uuid como string 

    protected $fillable = [
        'nome_comum',
        'nome_cientifico',
        'expectativa_vida',
        'peso_medio',
        'domestico',
    ];
}
