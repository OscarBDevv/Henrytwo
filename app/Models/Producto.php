<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }

    public function compras(){
        return $this->hasMany(Compra::class);
    }

    public function lotes(){
        return $this->hasMany(Lote::class);
    }

    public function unidadMedida(){
        return $this->belongsTo(UnidadMedida::class,'unidad_medida_id');
    }
}
