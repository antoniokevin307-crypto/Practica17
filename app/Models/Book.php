<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'autor',
        'editorial',
        'edicion',
        'fecha_lanzamiento',
        'imagen_portada',
        'categoria_id'
    ];

    /**
     * Get the category that owns the book.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'categoria_id');
    }
}
