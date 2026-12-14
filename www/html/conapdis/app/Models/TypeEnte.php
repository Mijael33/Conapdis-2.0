<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class TypeEnte
 *
 * @property $id
 * @property $name
 * @property $status
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TypeEnte extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'name' => 'required',
		'status' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['name','status'];
    
    // Attributes that are searchable
    static $searchable = ['name','status'];
    
    
}
