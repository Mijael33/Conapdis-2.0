<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrtesisLaboratory extends Model
{
    use SoftDeletes;

    protected $table = 'ortesis_laboratories';

    protected $fillable = [
        'laboratory_name',
        'laboratory_address',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'laboratory_phone',
        'tipo_protesis_id',
        'beneficiary_identity_number',
        'busine_id',
    ];

    // Relaciones
    public function estado()
    {
        return $this->belongsTo(Estado::class, 'estado_id');
    }

    public function municipio()
    {
        return $this->belongsTo(Municipio::class, 'municipio_id');
    }

    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class, 'parroquia_id');
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'busine_id');
    }
    public function protesis()
    {
        return $this->belongsTo(Protesis::class, 'tipo_protesis_id');
    }
}
