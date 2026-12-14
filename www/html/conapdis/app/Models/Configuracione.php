<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Configuracione
 * 
 * @property int $id
 * @property int $citas_por_dia
 * @property string|null $dias_bloqueados_citas
 * @property int $dias_previos_renovacion
 * @property string $nombre
 * @property float $porcentaje_personas_empresas
 * @property int $desplazamiento_carnet_1
 * @property int $desplazamiento_carnet_2
 * @property int $desplazamiento_carnet_3
 * @property int $desplazamiento_carnet_4
 * @property int $desplazamiento_carnet_5
 * @property int $desplazamiento_horizontal_carnet
 * @property int $x_img_carnet
 * @property int $y_img_carnet
 * @property string|null $current_dir
 * @property int|null $file_count
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class Configuracione extends Model
{
	protected $table = 'configuraciones';

	protected $casts = [
		'citas_por_dia' => 'int',
		'dias_previos_renovacion' => 'int',
		'porcentaje_personas_empresas' => 'float',
		'desplazamiento_carnet_1' => 'int',
		'desplazamiento_carnet_2' => 'int',
		'desplazamiento_carnet_3' => 'int',
		'desplazamiento_carnet_4' => 'int',
		'desplazamiento_carnet_5' => 'int',
		'desplazamiento_horizontal_carnet' => 'int',
		'x_img_carnet' => 'int',
		'y_img_carnet' => 'int',
		'file_count' => 'int'
	];

	protected $fillable = [
		'citas_por_dia',
		'dias_bloqueados_citas',
		'dias_previos_renovacion',
		'nombre',
		'porcentaje_personas_empresas',
		'desplazamiento_carnet_1',
		'desplazamiento_carnet_2',
		'desplazamiento_carnet_3',
		'desplazamiento_carnet_4',
		'desplazamiento_carnet_5',
		'desplazamiento_horizontal_carnet',
		'x_img_carnet',
		'y_img_carnet',
		'current_dir',
		'file_count',
		'created_by',
		'updated_by'
	];
}
