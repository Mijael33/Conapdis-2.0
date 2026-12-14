<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class Comite
 *
 * @property $id
 * @property $nombre
 * @property $nombre_consejo_comunal
 * @property $fecha_constitucion
 * @property $estado
 * @property $municipio
 * @property $parroquia
 * @property $sector
 * @property $correlativo
 * @property $fecha_registro
 * @property $fecha_revisado
 * @property $created_by
 * @property $created_at
 * @property $updated_by
 * @property $updated_at
 * @property $deleted_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Comite extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'nombre' => 'required',
		'nombre_consejo_comunal' => 'required',
		'fecha_constitucion' => 'required',
		'estado' => 'required',
		'municipio' => 'required',
		'parroquia' => 'required',
		'sector' => 'required',
		'correlativo' => 'required',
		'fecha_registro' => 'required',
		'fecha_revisado' => 'required',
		'created_by' => 'required',
		'updated_by' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['nombre','nombre_consejo_comunal','fecha_constitucion','estado','municipio','parroquia','sector','correlativo','fecha_registro','fecha_revisado','created_by','updated_by'];
    
    // Attributes that are searchable
    static $searchable = ['nombre','nombre_consejo_comunal','fecha_constitucion','estado','municipio','parroquia','sector','correlativo','fecha_registro','fecha_revisado','created_by','updated_by'];
    
    
}
