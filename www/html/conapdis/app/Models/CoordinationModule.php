<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class CoordinationModule
 *
 * @property $id
 * @property $name
 * @property $slug
 * @property $module_id
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @property CoordinationWorkshop[] $coordinationWorkshops
 * @property Modulo $modulo
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CoordinationModule extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'name' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['name','slug','module_id'];
    
    // Attributes that are searchable
    static $searchable = ['name','slug','module_id'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function coordinationWorkshops()
    {
        return $this->hasMany('App\Models\CoordinationWorkshop', 'coordination_module_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function modulo()
    {
        return $this->hasOne('App\Models\Modulo', 'id', 'module_id');
    }
    
}
