<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Capacitacione
 * 
 * @property int $id
 * @property int|null $personas_discapacidad_id
 * @property string $nombre
 * @property string|null $instituto
 * @property string|null $mes_culminacion
 * @property string|null $ano_culminacion
 * @property string $duracion
 * @property int $relacionada_actividad_principal
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * @property int $actividad_realizada_en_ince
 * @property int $actividad_realizada_programa_o_mision_social
 * 
 * @property PersonasDiscapacidade|null $personas_discapacidade
 *
 * @package App\Models
 */
class Capacitacione extends Model
{
	protected $table = 'capacitaciones';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'relacionada_actividad_principal' => 'int',
		'actividad_realizada_en_ince' => 'int',
		'actividad_realizada_programa_o_mision_social' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'nombre',
		'instituto',
		'mes_culminacion',
		'ano_culminacion',
		'duracion',
		'relacionada_actividad_principal',
		'created_by',
		'updated_by',
		'actividad_realizada_en_ince',
		'actividad_realizada_programa_o_mision_social'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personas_discapacidad_id');
	}
}
