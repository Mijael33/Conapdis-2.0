<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Los atributos que son asignables masivamente.
     */
    protected $fillable = [
        'menu_id',
        'parent_id',
        'title',
        'url',
        'open_in_new_tab',
        'icon',
        'permissions',
        'roles',
        'order',
        'root'
    ];

    /**
     * Relación: Un elemento de menú pertenece a un menú.
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Relación: Un elemento de menú puede tener un elemento padre.
     */
    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    /**
     * Relación: Un elemento de menú puede tener muchos submenús (hijos).
     */
    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('order');
    }

 /*    public function children()
{
    return $this->hasMany(MenuItem::class, 'parent_id');
} */

    /**
     * Verificar si un usuario tiene acceso al elemento del menú según los permisos.
     */
    public function isVisibleForUser($user)
    {
        if (is_null($this->permissions)) {
            return true; // Si no hay permisos definidos, es visible para todos.
        }

        // Separar los permisos (si hay múltiples) y verificar si el usuario tiene alguno.
        $permissions = explode(',', $this->permissions);

        foreach ($permissions as $permission) {
            if ($user->can($permission)) {
                return true;
            }
        }

        return false;
    }
}