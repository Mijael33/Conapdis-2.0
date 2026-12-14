<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


/**
 * Class Suplier
 *
 * @property $id
 * @property $type_rif
 * @property $rif
 * @property $name
 * @property $phone
 * @property $email
 * @property $social networks
 * @property $state_id
 * @property $municipality_id
 * @property $parishe_id
 * @property $address
 * @property $goods_supplier
 * @property $goods_supplier_type
 * @property $services_supplier
 * @property $services_supplier_type
 * @property $available_physical_space
 * @property $state_id_physical_space
 * @property $municipality_id_physical_space
 * @property $parishe_id_physical_space
 * @property $address_physical_space
 * @property $type_disability_service
 * @property $has_staff
 * @property $staff_quantity
 * @property $has_equipment_multidisciplinary
 * @property $services_offer
 * @property $requires_proof_registration
 * @property $payment_voucher
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @property Estado $estado
 * @property Municipio $municipio
 * @property Parroquia $parroquia
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Suplier extends Model
{
    use SoftDeletes;

    
    // Validation rules for this model
    static $rules = [
		'type_rif' => 'required',
		'rif' => 'required',
		'name' => 'required',
		'phone' => 'required',
		'email' => 'required',];
    
    // Number of items to be shown per page
    protected $perPage = 20;

    // Attributes that should be mass-assignable
    protected $fillable = ['type_rif','rif','name','phone','email','social_networks','state_id','municipality_id','parishe_id','tipo_discapacidad_general_id','address','goods_supplier','goods_supplier_type','services_supplier','services_supplier_type','available_physical_space','state_id_physical_space','municipality_id_physical_space','parishe_id_physical_space','address_physical_space','type_disability_service','has_staff','staff_quantity','has_equipment_multidisciplinary','services_offer','requires_proof_registration','payment_voucher'];
    
    // Attributes that are searchable
    static $searchable = ['type_rif','rif','name','phone','email','social_networks','state_id','municipality_id','parishe_id','tipo_discapacidad_general_id','address','goods_supplier','goods_supplier_type','services_supplier','services_supplier_type','available_physical_space','state_id_physical_space','municipality_id_physical_space','parishe_id_physical_space','address_physical_space','type_disability_service','has_staff','staff_quantity','has_equipment_multidisciplinary','services_offer','requires_proof_registration','payment_voucher'];
    
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function estado()
    {
        return $this->hasOne('App\Models\Estado', 'id', 'state_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function municipio()
    {
        return $this->hasOne('App\Models\Municipio', 'id', 'municipality_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function parroquia()
    {
        return $this->hasOne('App\Models\Parroquia', 'id', 'parishe_id');
    }
    
}
