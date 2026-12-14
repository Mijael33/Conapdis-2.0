<?php

namespace App\Http\Resources\Admin;

use App\Models\GuideInspection;
use App\Http\Resources\Admin\UserResource;
use App\Http\Resources\Admin\BusineResource;
use App\Http\Resources\Admin\ExpedientResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ActOfComplianceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                        => $this->id,
            'num_acta'                  => $this->num_acta,
            'date'                      => $this->date,
            'hour'                      => $this->hour,
            'user_id_inspector'         => $this->whenLoaded('user_inspector'),
            'user_id'                   => $this->user_id_inspector,
            'busine'                    => new BusineResource($this->whenLoaded('busine')),
            'busine_id'                 => $this->busine_id,
            'expedient'                 => new ExpedientResource($this->whenLoaded('expedient')),
            'expedient_id'              => $this->expedient_id,
            'guide'                     => new GuideInspectionResource($this->whenLoaded('guide')),
            'orderingBallot'            => $this->orderingBallot,
            'guide_id'                  => $this->guide_id,
            'created_at'                => $this->created_at,
            'updated_at'                => $this->updated_at,
            'deleted_at'                => $this->deleted_at,

        ];
    }
}
