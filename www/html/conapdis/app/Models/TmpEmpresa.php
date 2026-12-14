<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TmpEmpresa
 * 
 * @property int $id_empresa
 * @property string $tipo_rif
 * @property string $numero_rif
 * @property string $razon_social
 * @property string $estatus
 *
 * @package App\Models
 */
class TmpEmpresa extends Model
{
	protected $table = 'tmp_empresas';
	protected $primaryKey = 'id_empresa';
	public $timestamps = false;

	protected $fillable = [
		'tipo_rif',
		'numero_rif',
		'razon_social',
		'estatus'
	];
}
