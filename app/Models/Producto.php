<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id', 'nombre', 'descripcion', 'precio',
        'stock', 'stock_minimo', 'imagen', 'activo'
    ];

    /**
     * URL pública de la imagen del producto, o null si no tiene.
     * Las imágenes se guardan en el disco "public" (storage/app/public/productos).
     */
    public function getImagenUrlAttribute(): ?string
    {
        return $this->imagen ? Storage::disk('public')->url($this->imagen) : null;
    }
}
