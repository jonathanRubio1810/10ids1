<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Producto extends Model
{
    use HasFactory;

    // Campos que se pueden insertar/actualizar
    protected $fillable = [
        'codigo',
        'nombre',
        'precio',
        'porcentaje_impuesto'
    ];

    // Atributos extra que queremos que siempre se devuelvan en el JSON
    protected $appends = ['precio_final'];

    /**
     * Calcula el Precio Final (Precio + Impuesto)
     */
    protected function precioFinal(): Attribute
    {
        return Attribute::make(
            get: function () {
                $impuesto = $this->precio * ($this->porcentaje_impuesto / 100);
                return round($this->precio + $impuesto, 2);
            }
        );
    }
}