<?php

namespace App\Http\Resources\Admin;

use App\Http\Resources\Admin\UserResource;
use App\Http\Resources\Admin\BusineResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\GuideInspectionResource;

class CertificateAbiResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                        => $this->id,
            'number_certificate'        => $this->number_certificate,
            'date_certificate'          => $this->date_certificate,
            'due_date'                  => $this->due_date,
            'user_id_inspector'         => new UserResource($this->whenLoaded('user_id_inspector')),
            'guide'                     => new GuideInspectionResource($this->guide),
            'busine'                    => new BusineResource($this->whenLoaded('busine')),
            'busine_id'                 => $this->busine_id,
            'status'                    => $this->status,
            'created_at'                => $this->created_at,
            'updated_at'                => $this->updated_at,
            'deleted_at'                => $this->deleted_at,

        ];
    }
}
