<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class CoordinationWorkshop
 *
 * @property $id
 * @property $description
 * @property $hours
 * @property $coordination_module_id
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @property CoordinationModule $coordinationModule
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CoordinationWorkshop extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['description','hours','coordination_module_id'];
    
    // Attributes that are searchable
    static $searchable = ['description','hours','coordination_module_id'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function coordinationModule()
    {
        return $this->hasOne('App\Models\CoordinationModule', 'id', 'coordination_module_id');
    }
    
}
