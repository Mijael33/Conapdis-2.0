<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonasCertificada
 * 
 * @property int $id
 * @property int|null $personas_discapacidad_id
 * @property string $url_foto
 * @property string|null $numero_historia_medica
 * @property string|null $url_informe_medico
 * @property int|null $medico_id
 * @property int $tiene_talento
 * @property int|null $numero_certificado
 * @property string|null $numero_folio
 * @property Carbon $fecha_emision
 * @property Carbon $fecha_vencimiento
 * @property int|null $jornada_id
 * @property int|null $extravio_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 * @property int $impreso
 * @property int $numero_impresiones
 * @property string|null $codigoqr
 * @property int|null $motivoreimpresion_id
 * 
 * @property Certificado $certificado
 *
 * @package App\Models
 */
class PersonasCertificada extends Model
{
	protected $table = 'personas_certificadas';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'medico_id' => 'int',
		'tiene_talento' => 'int',
		'numero_certificado' => 'int',
		'fecha_emision' => 'datetime',
		'fecha_vencimiento' => 'datetime',
		'jornada_id' => 'int',
		'extravio_id' => 'int',
		'impreso' => 'int',
		'numero_impresiones' => 'int',
		'motivoreimpresion_id' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'url_foto',
		'numero_historia_medica',
		'url_informe_medico',
		'medico_id',
		'tiene_talento',
		'numero_certificado',
		'numero_folio',
		'fecha_emision',
		'fecha_vencimiento',
		'jornada_id',
		'extravio_id',
		'created_by',
		'updated_by',
		'impreso',
		'numero_impresiones',
		'codigoqr',
		'motivoreimpresion_id'
	];

	public function certificado()
	{
		return $this->hasOne(Certificado::class, 'personas_certificadas_id');
	}

	public function personasDiscapacidad()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personas_discapacidad_id');
	}
}
