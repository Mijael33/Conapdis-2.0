<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Personascertificasmmmm
 * 
 * @property string|null $cedula
 * @property string|null $nombres
 * @property string|null $apellidos
 * @property int|null $Numerocertificado
 * @property string|null $estado
 * @property string|null $municipio
 * @property string|null $parroquia
 *
 * @package App\Models
 */
class Personascertificasmmmm extends Model
{
	protected $table = 'personascertificasmmmm';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'Numerocertificado' => 'int'
	];

	protected $fillable = [
		'cedula',
		'nombres',
		'apellidos',
		'Numerocertificado',
		'estado',
		'municipio',
		'parroquia'
	];
}
