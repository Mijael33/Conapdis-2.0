<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Parish extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'parroquias';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'municipio_id',
        'estado_id',
        'nombre',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];

    public function municipality()
    {
        return $this->belongsTo(Municipality::class, 'municipio_id');
    }

    public function state()
    {
        return $this->belongsTo(Municipality::class, 'estado_id');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
