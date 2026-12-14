<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkshopRepairTechnicalHelp extends Model
{
    use SoftDeletes;

    protected $table = 'worshop_repair_technical_help';

    protected $fillable = [
        'workshop_name',
        'workshop_address',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'workshop_phone',
        'technical_device_id',
        'busine_id',
    ];

    // Relaciones
    public function estado()
    {
        return $this->belongsTo(State::class, 'estado_id');
    }

    public function municipio()
    {
        return $this->belongsTo(Municipality::class, 'municipio_id');
    }

    public function parroquia()
    {
        return $this->belongsTo(Parish::class, 'parroquia_id');
    }

    public function technicalDevice()
    {
        return $this->belongsTo(TiposAyudaTecnica::class, 'technical_device_id');
    }

    public function busine()
    {
        return $this->belongsTo(Busine::class, 'busine_id');
    }
}
