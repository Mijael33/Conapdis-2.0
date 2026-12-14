<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/**
 * Class Sectore
 *
 * @property $id
 * @property $estado_id
 * @property $municipio_id
 * @property $parroquia_id
 * @property $nombre
 * @property $created_by
 * @property $created_at
 * @property $updated_by
 * @property $updated_at
 *
 * @property Empresa[] $empresas
 * @property Jornada[] $jornadas
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Sectore extends Model
{
    
    
    // Validation rules for this model
    static $rules = [
		'nombre' => 'required',
		'created_by' => 'required',
		'updated_by' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['estado_id','municipio_id','parroquia_id','nombre','created_by','updated_by'];
    
    // Attributes that are searchable
    static $searchable = ['estado_id','municipio_id','parroquia_id','nombre','created_by','updated_by'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function empresas()
    {
        return $this->hasMany('App\Models\Empresa', 'sector_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jornadas()
    {
        return $this->hasMany('App\Models\Jornada', 'sector_id', 'id');
    }
    
}
