<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class GformWorkshop
 * 
 * @property int $id
 * @property string|null $description
 * @property string $status
 * @property string $format
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|GformAttendance[] $gform_attendances
 * @property Collection|GformTrainingContent[] $gform_training_contents
 * @property Collection|GformTrainingRequest[] $gform_training_requests
 *
 * @package App\Models
 */
class GformWorkshop extends Model
{
	use SoftDeletes;
	protected $table = 'gform_workshops';

	protected $fillable = [
		'description',
		'status',
		'format'
	];

	public function gform_attendances()
	{
		return $this->hasMany(GformAttendance::class, 'workshop_id');
	}

	public function gform_training_contents()
	{
		return $this->hasMany(GformTrainingContent::class, 'workshop_id');
	}

	public function gform_training_requests()
	{
		return $this->hasMany(GformTrainingRequest::class, 'workshop_id');
	}
	public function coordinationWorkshop()
    {
        return $this->belongsTo(CoordinationWorkshop::class, 'coordination_workshop_id');
    }
}
