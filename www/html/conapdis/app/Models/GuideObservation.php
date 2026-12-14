<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuideObservation extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'guide_observations';

    protected $dates = [
        'date_observation',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'date_observation',
        'observation',
        'guide_inspection_id',
        'user_id',
        'fecha_suspension',
        'hora_suspension',
        'motivos_suspension',
        'observaciones_suspension',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
