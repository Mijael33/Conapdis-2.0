<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonasMisione
 * 
 * @property int $id
 * @property int|null $personas_discapacidad_id
 * @property int|null $tipo_mision_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class PersonasMisione extends Model
{
	protected $table = 'personas_misiones';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'tipo_mision_id' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'tipo_mision_id',
		'created_by',
		'updated_by'
	];
}
