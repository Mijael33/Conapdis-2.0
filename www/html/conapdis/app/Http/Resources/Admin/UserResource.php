<?php

namespace App\Http\Resources\Admin;

use Carbon\Carbon;
use App\Http\Resources\Admin\BusineResource;
use App\Models\InspeccionUnit;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                    => $this->id,
            'first_name'            => $this->first_name,
            'firstName'             => $this->first_name,
            'last_name'             => $this->last_name,
            'lastName'              => $this->last_name,
            'username'              => $this->username,
            'roles'                 => $this->roles,
            //'username_canonical'    => $this->username_canonical,
            'email'                 => $this->email,
            //'email_canonical'       => $this->email_canonical,
            //'email_verified_at'     => $this->email_verified_at,
            'password'              => $this->password,
            'remember_token'        => $this->remember_token,
            //'password_requested_at' => $this->password_requested_at,
            'enabled'               => $this->enabled == 1 ? true : false,
            'last_login'            => $this->last_login,
            //'confirmation_token'    => $this->confirmation_token,
            'country_id'            => $this->country_id,
            'state_id'              => $this->id_estado,
            'state'                 => $this->whenLoaded('state'),
            'municipality_id'       => $this->municipality_id,
            'municipality'          => $this->whenLoaded('municipality'),
            'position_id'           => $this->position_id,
            'position'              => new PositionResource($this->whenLoaded('position')),
            'parishe_id'            => $this->parishe_id,
            'parishe'               => $this->whenLoaded('parishe'),
            'providence_administrative' => $this->providence_administrative,
            'providence_date'       => $this->providence_date,
            'inspection_unit_id'    => $this->inspection_unit_id,
            'inspection_unit'       => new InspeccionUnitResource($this->whenLoaded('inspection_unit')),
            'colour'                => $this->colour,
            'empresa_id'            => $this->empresa_id,
            'busine'                => new BusineResource($this->whenLoaded('busine')),
            'created_at'            => $this->created_at,
            'updated_at'            => $this->updated_at,
            'deleted_at'            => $this->deleted_at
            
        ];

    }
}
