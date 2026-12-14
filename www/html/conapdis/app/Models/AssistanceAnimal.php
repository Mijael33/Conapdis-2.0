<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AssistanceAnimal
 * 
 * @property int $id
 * @property string $nombre_animal
 * @property string $especie
 * @property string|null $raza
 * @property string|null $sexo
 *
 * @package App\Models
 */
class AssistanceAnimal extends Model
{
	protected $table = 'assistance_animal';
	public $timestamps = false;

	protected $fillable = [
		'nombre_animal',
        'especie',
        'raza',
        'sexo'

	];
}
