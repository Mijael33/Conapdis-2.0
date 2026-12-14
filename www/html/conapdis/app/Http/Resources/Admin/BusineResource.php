<?php

namespace App\Http\Resources\Admin;

use App\Models\Country;
use App\Models\EconomicActivy;
use App\Models\EconomicSector;
use App\Http\Resources\Admin\StateResource;
use App\Http\Resources\Admin\ParishResource;
use App\Http\Resources\Admin\CountryResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\CompanyTypeResource;
use App\Http\Resources\Admin\MunicipalityResource;

class BusineResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id"                            =>  $this->id,
            "accesibilidad"                 =>  $this->accesibilidad,
            "acceso_directo"                =>  $this->acceso_directo,
            "ascensores"                    =>  $this->ascensores,
            "attached_body"                 =>  $this->organismo_inscrito_a,
            "banos_acondicionados"          =>  $this->banos_acondicionados,
            "buena_iluminacion"             =>  $this->buena_iluminacion,
            "comercial_designation"         =>  $this->objeto_empresa,
            "company_name"                  =>  $this->nombre,
            "company_types_id"              =>  $this->tipos_empresa_id,
            'company_types'                 =>  new CompanyTypeResource($this->company_types),
            "economic_activity_id"          =>  $this->actividades_economica_id,
            'economic_activity'             =>  new EconomicActivyResource($this->economic_activity),
            "economic_sectors_id"           =>  $this->sectores_empresa_id,
            'economic_sectors'              =>  new EconomicSectorResource($this->economic_sectors),
            "email"                         =>  $this->correo_electronico,
            "email_r"                       =>  $this->correo_electronico_responsable_aplicacion,
            "email_rl"                      =>  $this->correo_electronico_representante_legal,
            "employer_number_ivss"          =>  $this->numero_patronal_ivss,
            "escaleras"                     =>  $this->escaleras,
            "first_name"                    =>  $this->nombres_responsable_aplicacion,
            "first_name_rl"                 =>  $this->nombres_representante_legal,
            "folio"                         =>  $this->registro_mercantil_folio,
            "herramientas_tecnologicas"     =>  $this->herramientas_tecnologicas,
            "identity_card_rl"              =>  $this->cedula_representante_legal,
            "last_name"                     =>  $this->apellidos_responsable_aplicacion,
            "last_name_rl"                  =>  $this->apellidos_representante_legal,
            "location"                      =>  $this->direccion,
            "municipality_id"               =>  $this->municipio_id,
            'municipality'                  =>  new MunicipalityResource($this->municipality),
            "number"                        =>  $this->registro_mercantil_numero,
            "observations"                  =>  $this->observaciones,
            "parishe_id"                    =>  $this->parroquia_id,
            'parishe'                       =>  new ParishResource($this->parishe),
            'country'                       =>  new CountryResource(Country::find(1)),
            'country_id'                    =>  $this->country_id,
            "pasamanos"                     =>  $this->pasamanos,
            "pasillos"                      =>  $this->pasillos,
            "password"                      =>  $this->password,
            "phone"                         =>  $this->telefono1,
            "telefono2"                     =>  $this->telefono2,
            "telefono3"                     =>  $this->telefono3,
            "type_identity_card"            =>  $this->tipos_cedula_representante_legal_id,
            "telefono1_representante_legal" =>  $this->telefono1_representante_legal,
            "telefono2_representante_legal" =>  $this->telefono2_representante_legal,
            "telefono3_representante_legal" =>  $this->telefono3_representante_legal,
            "cargo_representante_legal"     =>  $this->cargo_representante_legal,
            "position"                      =>  new PositionResource($this->position),
            "sector_id"                     =>  $this->sector_id,
            "puertas_adaptadas"             =>  $this->puertas_adaptadas,
            "puestos_de_estacionamiento"    =>  $this->puestos_de_estacionamiento,
            "rampas"                        =>  $this->rampas,
            "senalizacion"                  =>  $this->senalizacion,
            "senalizaciones_luminosas"      =>  $this->senalizaciones_luminosas,
            "state_id"                      =>  $this->estado_id,
            'state'                         =>  new StateResource($this->state),
            "tomo"                          =>  $this->registro_mercantil_tomo,
            "transporte_empresa"            =>  $this->transporte_empresa,
            "transporte_publico"            =>  $this->transporte_publico,
            "rif"                           =>  $this->rif,
            "viabilidad"                    =>  $this->viabilidad,
            "web"                           =>  $this->pagina_web,
            "created_by"                    =>  $this->created_by,
            "updated_by"                    =>  $this->updated_by,
            "username"                      =>  $this->username,
            "type_rif"                      =>  $this->tipos_cedula_id,
            "hospital_center"               =>  $this->hospital_center,
            "human_help"                    =>  $this->human_help,
            "maintenance_and_repair"        =>  $this->maintenance_and_repair,
            "ortesis_protesis"              =>  $this->ortesis_protesis,
            "ortesis_laboratories"          =>  $this->ortesis_laboratories,
            "has_workers_interpretes"       =>  $this->has_workers_interpretes,
            "have_certificate"              =>  $this->have_certificate,
            "is_educational_center"         =>  $this->is_educational_center,
            "has_delivered_homes"           =>  $this->has_delivered_homes,
            "registro_mercantil_ano"        =>  $this->registro_mercantil_ano,
        ];
    }
}
