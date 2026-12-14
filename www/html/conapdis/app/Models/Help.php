<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class Help
 *
 * @property $id
 * @property $descripcion
 * @property $status
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @property HelpOng[] $helpOngs
 * @property HelpSpecific[] $helpSpecifics
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Help extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'descripcion' => 'required',
		'status' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['descripcion','status'];
    
    // Attributes that are searchable
    static $searchable = ['descripcion','status'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function helpOngs()
    {
        return $this->hasMany('App\Models\HelpOng', 'help_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function helpSpecifics()
    {
        return $this->hasMany('App\Models\HelpSpecific', 'help_id', 'id');
    }
    
}
