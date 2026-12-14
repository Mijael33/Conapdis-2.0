<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Declaracione;

class InspectionRequestResource extends JsonResource
{
    public function toArray($request)
    {
        // Obtener la última declaración por empresa (bussine_id)
        $ultimaDeclaracion = null;
        if (!empty($this->bussine_id)) {
            $ultimaDeclaracion = Declaracione::where('empresa_id', $this->bussine_id)
                ->orderByDesc('fecha_registro')
                ->orderByDesc('id')
                ->first();
        }

        return [
            'id'                    => $this->id,
            'date'                  => $this->date->format('Y-m-d'),
            'country_id'            => $this->country_id,
            'country'               => new CountryResource($this->whenLoaded('country')),
            'state_id'              => $this->state_id,
            'state'                 => new StateResource($this->whenLoaded('state')),
            'municipality_id'       => $this->municipality_id,
            'municipality'          => new MunicipalityResource($this->whenLoaded('municipality')),
            'expedient'             => $this->expedient,
            'file_number'           => $this->file_number,
            'payroll_number'        => $this->payroll_number,
            'nomina_total_trabajadores' => optional($ultimaDeclaracion)->numero_total_trabajadores,
            'inspection_unit'       => $this->whenLoaded('inspection_unit'),
            'inspection_unit_id'    => $this->inspection_unit_id,
            'parishe'               => new ParishResource($this->whenLoaded('parishe')),
            'parishe_id'            => $this->parishe_id,
            'bussine'               => new BusineResource($this->whenLoaded('bussine')),
            'bussine_id'            => $this->bussine_id,
            'created_at'            => $this->created_at,
            'updated_at'            => $this->updated_at,
            'deleted_at'            => $this->deleted_at

        ];
    }
}
