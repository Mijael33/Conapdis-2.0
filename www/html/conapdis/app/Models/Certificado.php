<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Certificado
 * 
 * @property int $numero_certificado
 * @property int|null $personas_certificadas_id
 * 
 * @property PersonasCertificada|null $personas_certificada
 *
 * @package App\Models
 */
class Certificado extends Model
{
	protected $table = 'certificados';
	protected $primaryKey = 'numero_certificado';
	public $timestamps = false;

	protected $casts = [
		'personas_certificadas_id' => 'int'
	];

	protected $fillable = [
		'personas_certificadas_id',
		'numero_certificado'
	];

	public function personas_certificada()
	{
		return $this->belongsTo(PersonasCertificada::class, 'personas_certificadas_id');
	}
}
