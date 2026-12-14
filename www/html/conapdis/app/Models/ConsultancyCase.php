<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/**
 * Class ConsultancyCase
 *
 * @property $id
 * @property $busine_id
 * @property $guide_inspection_id
 * @property $user_id
 * @property $status
 * @property $observations
 * @property $created_at
 * @property $updated_at
 *
 * @property Empresa $empresa
 * @property FosUser $fosUser
 * @property GuideInspection $guideInspection
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ConsultancyCase extends Model
{
    
    
    // Validation rules for this model
    static $rules = [
		'busine_id' => 'required',
		'guide_inspection_id' => 'required',
		'user_id' => 'required',
		'status' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['busine_id','guide_inspection_id','user_id','status','observations'];
    
    // Attributes that are searchable
    static $searchable = ['busine_id','guide_inspection_id','user_id','status','observations'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function busine()
    {
        return $this->hasOne('App\Models\Empresa', 'id', 'busine_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function fosUser()
    {
        return $this->hasOne('App\Models\FosUser', 'id', 'user_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function guideInspection()
    {
        return $this->hasOne('App\Models\GuideInspection', 'id', 'guide_inspection_id');
    }
    
}
