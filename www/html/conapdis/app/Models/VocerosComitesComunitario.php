<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VocerosComitesComunitario
 * 
 * @property int $id
 * @property int $personas_certificada_id
 * @property int|null $personas_certificada_suplente_id
 * @property int $comites_comunitario_id
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class VocerosComitesComunitario extends Model
{
	protected $table = 'voceros_comites_comunitarios';

	protected $casts = [
		'personas_certificada_id' => 'int',
		'personas_certificada_suplente_id' => 'int',
		'comites_comunitario_id' => 'int'
	];

	protected $fillable = [
		'personas_certificada_id',
		'personas_certificada_suplente_id',
		'comites_comunitario_id',
		'created_by',
		'updated_by'
	];
}
