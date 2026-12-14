<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class CompanyNotification
 *
 * @property $id
 * @property $user_id_fiscal
 * @property $empresa_id
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @property Empresa $empresa
 * @property FosUser $fosUser
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CompanyNotification extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'user_id_fiscal' => 'required',
		'empresa_id' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['user_id_fiscal','empresa_id'];
    
    // Attributes that are searchable
    static $searchable = ['user_id_fiscal','empresa_id'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function empresa()
    {
        return $this->hasOne('App\Models\Empresa', 'id', 'empresa_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function fosUser()
    {
        return $this->hasOne('App\Models\FosUser', 'id', 'user_id_fiscal');
    }
    
}
