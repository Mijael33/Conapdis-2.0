<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class GuideInspectionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                        => $this->id,
            'num_guia'                  => $this->num_guia,
            'date_inspection'           => $this->date_inspection,
            'inspection_unit'           => $this->whenLoaded('inspection_unit'),
            'inspection_unit_id'        => $this->inspection_unit_id,
            'inspection_request'        => $this->whenLoaded('inspection_request'),
            'inspection_request_id'     => $this->inspection_request_id,
            'user_id_inspector'         => $this->whenLoaded('user_id_inspector'),
            'user_id'                   => $this->user_id,
            'busine'                    => new BusineResource($this->whenLoaded('busine')),
            'busine_id'                 => $this->busine_id,
            'expedient'                 => $this->whenLoaded('expedient'),
            'expedient_id'              => $this->expedient_id,
            'occupation_type'           => $this->whenLoaded('occupation_type'),
            'occupation_type_id'        => $this->occupation_type_id,
            'position'                  => $this->whenLoaded('position'),
            'position_id'               => $this->position_id,
            "name_admin_designe"        => $this->name_admin_designe,
            "last_name_admin_designe"   => $this->last_name_admin_designe,
            "identity_card_admin"       => $this->identity_card_admin,
            "phone_admin"               => $this->phone_admin,
            "email_admin"               => $this->email_admin,
            "people_disabilities"       => $this->people_disabilities,
            'created_at'                => $this->created_at,
            'updated_at'                => $this->updated_at,
            'deleted_at'                => $this->deleted_at,
            'guideAccessibilityReq'     => $this->guideAccessibilityReq,
            'guidelaborInsertion'       => $this->guidelaborInsertion,
            'guideObservation'          => $this->guideObservation,
            'guidePreferentialAttention'=> $this->guidePreferentialAttention,
            'guideWorkerRegistration'   => $this->guideWorkerRegistration,

        ];
    }
}
