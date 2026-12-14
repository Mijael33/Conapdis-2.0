<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RegistrosEnAuditorium
 * 
 * @property string $cedula
 *
 * @package App\Models
 */
class RegistrosEnAuditorium extends Model
{
	protected $table = 'registros_en_auditoria';
	protected $primaryKey = 'cedula';
	public $incrementing = false;
	public $timestamps = false;
}
