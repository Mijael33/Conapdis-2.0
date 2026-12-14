<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class TiposDiscapacidadGeneral
 *
 * @property $id
 * @property $tipo_discapacidad_id
 * @property $nombre
 * @property $created_by
 * @property $created_at
 * @property $updated_by
 * @property $updated_at
 * @property $deleted_at
 *
 * @property Localizacion[] $localizacions
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TiposDiscapacidadGeneral extends Model
{
    use SoftDeletes;
    
    public $table = 'tipos_discapacidad_general';
    
    // Validation rules for this model
    static $rules = [
		'nombre' => 'required',
		'created_by' => 'required',
		'updated_by' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['tipo_discapacidad_id','nombre','created_by','updated_by'];
    
    // Attributes that are searchable
    static $searchable = ['tipo_discapacidad_id','nombre','created_by','updated_by'];
    

    public function tipoDiscapacidad()
    {
        return $this->belongsTo(TiposDiscapacidad::class, 'tipo_discapacidad_id');
    }
    
}
