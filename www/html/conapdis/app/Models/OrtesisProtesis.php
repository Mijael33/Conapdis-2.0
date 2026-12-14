<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrtesisProtesis extends Model
{
    use SoftDeletes;

    protected $table = 'ortesis_protesis';

    protected $fillable = [
        'company_name',
        'tipo',
        'tipo_protesis_id',
        'tipo_ortesis_id',
        'otros',
        'busine_id',
    ];
    protected $casts = [
        'tipo_protesis_id' => 'integer',
        'tipo_ortesis_id' => 'integer',
        'busine_id' => 'integer',
    ];
    // Relación con Empresa
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'busine_id');
    }
    // Relación con Protesis
    public function protesis()
    {
        return $this->belongsTo(Protesis::class, 'tipo_protesis_id');
    }
    // Relación con Ortesis
    public function ortesis()
    {
        return $this->belongsTo(Ortesis::class, 'tipo_ortesis_id');
    }
}
