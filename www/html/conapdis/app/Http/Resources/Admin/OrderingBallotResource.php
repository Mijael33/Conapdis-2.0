<?php

namespace App\Http\Resources\Admin;

use App\Http\Resources\Admin\UserResource;
use App\Http\Resources\Admin\BusineResource;
use App\Http\Resources\Admin\ExpedientResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\GuideInspectionResource;

class OrderingBallotResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                        => $this->id,
            'num_boleta'                => $this->num_boleta,
            'date'                      => $this->date,
            'hour'                      => $this->hour,
            'user_id_inspector'         => $this->whenLoaded('user_id_inspector'),
            'user_id'                   => $this->user_id,
            'busine'                    => new BusineResource($this->whenLoaded('busine')),
            'busine_id'                 => $this->busine_id,
            'expedient'                 => new ExpedientResource($this->whenLoaded('expedient')),
            'expedient_id'              => $this->expedient_id,
            'guide'                     => new GuideInspectionResource($this->whenLoaded('guide')),
            'guide_id'                  => $this->guide_id,
            'created_at'                => $this->created_at,
            'updated_at'                => $this->updated_at,
            'deleted_at'                => $this->deleted_at,
            'guideAccessibilityReq'     => $this->guideAccessibilityReq,
            'guidelaborInsertion'       => $this->guidelaborInsertion,
            'guideObservation'          => $this->guideObservation,
            'guidePreferentialAttention'=> $this->guidePreferentialAttention,
            'guideWorkerRegistration'   => $this->guideWorkerRegistration,
            'orderingAccessibilities'   => $this->orderingAccessibilities,

        ];
    }
}
