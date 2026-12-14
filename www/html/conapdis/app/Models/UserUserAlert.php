<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UserUserAlert
 * 
 * @property int $user_alert_id
 * @property int $user_id
 * @property bool $read
 * 
 * @property UserAlert $user_alert
 *
 * @package App\Models
 */
class UserUserAlert extends Model
{
	protected $table = 'user_user_alert';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'user_alert_id' => 'int',
		'user_id' => 'int',
		'read' => 'bool'
	];

	protected $fillable = [
		'user_alert_id',
		'user_id',
		'read'
	];

	public function user_alert()
	{
		return $this->belongsTo(UserAlert::class);
	}
}
