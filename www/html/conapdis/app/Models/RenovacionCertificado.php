<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RenovacionCertificado
 * 
 * @property int $id
 * @property int $personas_discapacidad_id
 * @property string $url_foto
 * @property string|null $numero_historia_medica
 * @property string|null $url_informe_medico
 * @property int $medico_id
 * @property string $numero_certificado
 * @property string|null $numero_folio
 * @property string|null $memo_renovacion
 * @property Carbon $fecha_emision
 * @property Carbon $fecha_vencimiento
 * @property Carbon $fecha_renovacion
 * @property int|null $jornada_id
 * @property int|null $extravio_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 *
 * @package App\Models
 */
class RenovacionCertificado extends Model
{
	protected $table = 'renovacion_certificados';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'medico_id' => 'int',
		'fecha_emision' => 'datetime',
		'fecha_vencimiento' => 'datetime',
		'fecha_renovacion' => 'datetime',
		'jornada_id' => 'int',
		'extravio_id' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'url_foto',
		'numero_historia_medica',
		'url_informe_medico',
		'medico_id',
		'numero_certificado',
		'numero_folio',
		'memo_renovacion',
		'fecha_emision',
		'fecha_vencimiento',
		'fecha_renovacion',
		'jornada_id',
		'extravio_id',
		'created_by',
		'updated_by'
	];
}
