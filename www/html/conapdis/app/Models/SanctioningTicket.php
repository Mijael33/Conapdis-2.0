<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class SanctioningTicket
 *
 * @property $id
 * @property $user_id
 * @property $busine_id
 * @property $guide_inspection_id
 * @property $current_date
 * @property $ticket_type
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 * @property $art_32
 * @property $art_33
 * @property $art_36
 * @property $art_56
 * @property $art_48
 * @property $art_49
 * @property $art_52
 * @property $art_54
 * @property $status
 *
 * @property Empresa $empresa
 * @property FosUser $fosUser
 * @property GuideInspection $guideInspection
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SanctioningTicket extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'user_id' => 'required',
		'busine_id' => 'required',
		'guide_inspection_id' => 'required',
		'ticket_type' => 'required',
		'status' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['user_id','busine_id','guide_inspection_id','current_date','ticket_type','art_32','art_33','art_36','art_56','art_48','art_49','art_52','art_54','status'];
    
    // Attributes that are searchable
    static $searchable = ['user_id','busine_id','guide_inspection_id','current_date','ticket_type','art_32','art_33','art_36','art_56','art_48','art_49','art_52','art_54','status'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function empresa()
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
