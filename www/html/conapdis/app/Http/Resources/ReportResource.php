<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'modulo_id' => $this->modulo_id,
            'modulo' => $this->whenLoaded('modulo', function () {
                return [
                    'id' => $this->modulo->id ?? null,
                    'name' => $this->modulo->name ?? null,
                ];
            }),
            'main_table' => $this->main_table,
            'selected_columns' => $this->selected_columns,
            'joins' => $this->joins,
            'default_filters' => $this->default_filters,
            'default_sort_by' => $this->default_sort_by,
            'is_active' => $this->is_active,
            'is_sql' => $this->is_sql,
            'custom_sql' => $this->custom_sql,
            'sql_parameters' => $this->sql_parameters,
            'sql_description' => $this->sql_description,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateTimeString() : null,
        ];
    }
}
