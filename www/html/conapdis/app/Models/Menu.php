<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Los atributos que son asignables masivamente.
     */
    protected $fillable = [
        'name',
        'description'
    ];

    /**
     * Relación: Un menú tiene muchos elementos de menú (items).
     */
    public function items()
    {
        return $this->hasMany(MenuItem::class)->orderBy('order');
    }
}