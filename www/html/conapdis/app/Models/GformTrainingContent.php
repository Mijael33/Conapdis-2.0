<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class GformTrainingContent
 * 
 * @property int $id
 * @property int $workshop_id
 * @property string|null $module
 * @property string|null $objetive
 * @property string|null $content
 * @property int|null $hours
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property GformWorkshop $gform_workshop
 *
 * @package App\Models
 */
class GformTrainingContent extends Model
{
	use SoftDeletes;
	protected $table = 'gform_training_content';

	protected $casts = [
		'workshop_id' => 'int',
		'hours' => 'int'
	];

	protected $fillable = [
		'workshop_id',
		'module',
		'objetive',
		'content',
		'hours'
	];

	public function gform_workshop()
	{
		return $this->belongsTo(GformWorkshop::class, 'workshop_id');
	}
}
