<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActOfCompliance extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'act_of_compliances';

    protected $dates = [
        'date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'num_acta',
        'date',
        'hour',
        'expedient_id',
        'guide_id',
        'busine_id',
        'user_id_inspector',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public static function boot()
    {
        parent::boot();
        ActOfCompliance::observe(new \App\Observers\ActOfComplianceActionObserver());
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setDateAttribute($value)
    {
        $this->attributes['date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function expedient()
    {
        return $this->belongsTo(Expedient::class, 'expedient_id');
    }

    public function guide()
    {
        return $this->belongsTo(GuideInspection::class, 'guide_id');
    }

    public function busine()
    {
        return $this->belongsTo(Busine::class, 'busine_id');
    }

    public function user_inspector()
    {
        return $this->belongsTo(User::class, 'user_id_inspector');
    }

    public function certtificadoAbi()
    {
        return $this->hasOne(CertificateAbi::class, 'busine_id', 'busine_id');
    }
}
