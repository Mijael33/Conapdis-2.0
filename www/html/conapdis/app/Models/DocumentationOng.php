<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class DocumentationOng
 *
 * @property $id
 * @property $ong_id
 * @property $rif
 * @property $acta
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @property Ong $ong
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DocumentationOng extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'ong_id' => 'required',
		'rif' => 'required',
		'acta' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['ong_id','rif','acta'];
    
    // Attributes that are searchable
    static $searchable = ['ong_id','rif','acta'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function ong()
    {
        return $this->hasOne('App\Models\Ong', 'id', 'ong_id');
    }
    
}
