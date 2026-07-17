<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $table = 'compras';

    protected $fillable = [
        'fecha',
        'valor',
        'cliente_id',
        'asesor_id',
        'automovil_id',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function asesor()
    {
        return $this->belongsTo(Asesor::class);
    }

    public function automovil()
    {
        return $this->belongsTo(Automovil::class);
    }
}