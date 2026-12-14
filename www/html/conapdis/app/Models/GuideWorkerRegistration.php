<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuideWorkerRegistration extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'guide_worker_registrations';

    public const HA_INFORMADO_CONAPDIS_RADIO = [
        '1' => 'Si',
        '0' => 'No',
    ];

    public const CONSTANCIA_PRIMER_SEM_RADIO = [
        '1' => 'Si',
        '0' => 'No',
    ];

    protected $dates = [
        'date_primer_sem',
        'date_segundo_sem',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'ha_informado_conapdis',
        'ultimo_periodo_inf',
        'constancia_primer_sem',
        'date_primer_sem',
        'constancia_segundo_sem',
        'date_segundo_sem',
        'guide_inspection_id',
        'periodo_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getDatePrimerSemAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setDatePrimerSemAttribute($value)
    {
        $this->attributes['date_primer_sem'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getDateSegundoSemAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setDateSegundoSemAttribute($value)
    {
        $this->attributes['date_segundo_sem'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function guide_inspection()
    {
        return $this->belongsTo(GuideInspection::class, 'guide_inspection_id');
    }
}
