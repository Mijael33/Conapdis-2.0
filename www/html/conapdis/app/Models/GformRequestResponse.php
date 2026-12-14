<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class GformRequestResponse
 * 
 * @property int $id
 * @property string $request_response
 * @property Carbon|null $confirmation_date
 * @property string|null $place
 * @property string|null $time
 * @property string|null $observations
 * @property int|null $attendance_list_printing
 * @property int|null $participation_certificates
 * @property int|null $transport
 * @property int|null $logistic_support
 * @property int|null $hydration
 * @property int|null $breakfast
 * @property int|null $lunch
 * @property int|null $refreshment
 * @property string|null $first_and_last_name
 * @property string|null $identity_card_facilitator
 * @property int $gform_training_request_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property GformTrainingRequest $gform_training_request
 *
 * @package App\Models
 */
class GformRequestResponse extends Model
{
	use SoftDeletes;
	protected $table = 'gform_request_response';

	protected $casts = [
		'confirmation_date' => 'datetime',
		'attendance_list_printing' => 'int',
		'participation_certificates' => 'int',
		'transport' => 'int',
		'logistic_support' => 'int',
		'hydration' => 'int',
		'breakfast' => 'int',
		'lunch' => 'int',
		'refreshment' => 'int',
		'gform_training_request_id' => 'int'
	];

	protected $fillable = [
		'request_response',
		'confirmation_date',
		'place',
		'time',
		'observations',
		'attendance_list_printing',
		'participation_certificates',
		'transport',
		'logistic_support',
		'hydration',
		'breakfast',
		'lunch',
		'refreshment',
		'first_and_last_name',
		'identity_card_facilitator',
		'gform_training_request_id'
	];

	public function gform_training_request()
	{
		return $this->belongsTo(GformTrainingRequest::class);
	}
}
