<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Concesionario extends Model
{
    use HasFactory;

    protected $table = 'concesionarios';

    protected $fillable = [
        'nombre',
        'ubicacion',
        'ciudad',
    ];

    public function asesores()
    {
        return $this->hasMany(Asesor::class);
    }
}