<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class TableSetting
 *
 * @property $id
 * @property $nombre_tabla
 * @property $es_principal
 * @property $descripcion
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TableSetting extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'nombre_tabla' => 'required',
		'es_principal' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['nombre_tabla','es_principal','descripcion'];
    
    // Attributes that are searchable
    static $searchable = ['nombre_tabla','es_principal','descripcion'];
    
    
}
