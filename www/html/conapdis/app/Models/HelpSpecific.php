<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class HelpSpecific
 *
 * @property $id
 * @property $descripcion
 * @property $help_id
 * @property $status
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @property HelpOng[] $helpOngs
 * @property Help $help
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class HelpSpecific extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'descripcion' => 'required',
		'help_id' => 'required',
		'status' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['descripcion','help_id','status'];
    
    // Attributes that are searchable
    static $searchable = ['descripcion','help_id','status'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function helpOngs()
    {
        return $this->hasMany('App\Models\HelpOng', 'help_specific_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function help()
    {
        return $this->hasOne('App\Models\Help', 'id', 'help_id');
    }
    
}
