<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class SanctioningTicketResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                        => $this->id,
            'user_id'                   => $this->user_id,
            'empresas'                    => new BusineResource($this->whenLoaded('empresa')),
            'busine_id'                 => $this->busine_id,
            'guide_inspection_id'       => $this->guide_inspection_id,
            'current_date'              => $this->current_date,
            'ticket_type'               => $this->ticket_type,
            'created_at'                => $this->created_at,
            'updated_at'                => $this->updated_at,
            'deleted_at'                => $this->deleted_at,
            "status"                    => $this->status

        ];
    }
}
