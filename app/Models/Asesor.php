<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asesor extends Model
{
    use HasFactory;

    protected $table = 'asesores';

    protected $fillable = [
        'nombre',
        'email',
        'celular',
        'concesionario_id',
    ];

    public function compras()
    {
        return $this->hasMany(Compra::class, 'asesor_id');
    }

    public function concesionario()
    {
        return $this->belongsTo(Concesionario::class);
    }
}