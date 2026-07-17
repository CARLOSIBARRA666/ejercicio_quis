<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Automovil extends Model
{
    use HasFactory;

    protected $table = 'automoviles';

    protected $fillable = [
        'marca',
        'modelo',
        'cilindraje',
    ];

    public function compras()
    {
        return $this->hasMany(Compra::class, 'automovil_id');
    }
}