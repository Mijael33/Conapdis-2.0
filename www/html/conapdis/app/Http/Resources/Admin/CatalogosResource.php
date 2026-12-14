<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogosResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'es_descripcion' => $this->descripcion,
        ];
    }
}
