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
 * Class GformTrainingRequest
 * 
 * @property int $id
 * @property Carbon $date_request
 * @property int $empresa_id
 * @property int $workshop_id
 * @property string|null $responsible
 * @property string $phone_number
 * @property int $invited_institutions
 * @property int|null $invited_people_number
 * @property int $estado_id
 * @property int $municipio_id
 * @property int $parroquia_id
 * @property string|null $address
 * @property int $number_of_participants
 * @property Carbon|null $proposed_date
 * @property string|null $zona
 * @property string $start_time
 * @property string $end_time
 * @property string|null $benchmark
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int $available_download
 * 
 * @property Empresa $empresa
 * @property Estado $estado
 * @property Municipio $municipio
 * @property Parroquia $parroquia
 * @property GformWorkshop $gform_workshop
 * @property Collection|GformAttendance[] $gform_attendances
 * @property Collection|GformEvaluationCompany[] $gform_evaluation_companies
 * @property Collection|GformFormationRequirement[] $gform_formation_requirements
 * @property Collection|GformRequestResponse[] $gform_request_responses
 *
 * @package App\Models
 */
class GformTrainingRequest extends Model
{
	use SoftDeletes;
	protected $table = 'gform_training_request';

	protected $casts = [
		'date_request' => 'datetime',
		'empresa_id' => 'int',
		'workshop_id' => 'int',
		'invited_institutions' => 'int',
		'invited_people_number' => 'int',
		'estado_id' => 'int',
		'municipio_id' => 'int',
		'parroquia_id' => 'int',
		'number_of_participants' => 'int',
		'proposed_date' => 'datetime',
		'available_download' => 'int'
	];

	protected $fillable = [
		'date_request',
		'empresa_id',
		'workshop_id',
		'responsible',
		'phone_number',
		'invited_institutions',
		'invited_people_number',
		'estado_id',
		'municipio_id',
		'parroquia_id',
		'address',
		'number_of_participants',
		'proposed_date',
		'zona',
		'start_time',
		'end_time',
		'benchmark',
		'status',
		'available_download'
	];

	public function empresa()
	{
		return $this->belongsTo(Empresa::class);
	}

	public function estado()
	{
		return $this->belongsTo(Estado::class);
	}

	public function municipio()
	{
		return $this->belongsTo(Municipio::class);
	}

	public function parroquia()
	{
		return $this->belongsTo(Parroquia::class);
	}

	public function gform_workshop()
	{
		return $this->belongsTo(GformWorkshop::class, 'workshop_id');
	}

	public function gform_attendances()
	{
		return $this->hasMany(GformAttendance::class);
	}

	public function gform_evaluation_companies()
	{
		return $this->hasMany(GformEvaluationCompany::class);
	}

	public function gform_formation_requirements()
	{
		return $this->hasMany(GformFormationRequirement::class);
	}

	public function gform_request_responses()
	{
		return $this->hasMany(GformRequestResponse::class);
	}
}
