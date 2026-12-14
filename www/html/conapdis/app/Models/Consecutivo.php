<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Consecutivo
 * 
 * @property int $consecutivo
 *
 * @package App\Models
 */
class Consecutivo extends Model
{
	protected $table = 'consecutivos';
	protected $primaryKey = 'consecutivo';
	public $timestamps = false;
}
