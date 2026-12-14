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
 * Class GformTrainingRequirement
 * 
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|GformFormationRequirement[] $gform_formation_requirements
 *
 * @package App\Models
 */
class GformTrainingRequirement extends Model
{
	use SoftDeletes;
	protected $table = 'gform_training_requirements';

	protected $fillable = [
		'name'
	];

	public function gform_formation_requirements()
	{
		return $this->hasMany(GformFormationRequirement::class, 'gform_requirement_id');
	}
}
