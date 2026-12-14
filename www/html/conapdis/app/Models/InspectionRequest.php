<?php

namespace App\Models;

use \DateTimeInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InspectionRequest extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'inspection_requests';

    protected $dates = [
        'date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'payroll_number',
        'file_number',
        'date',
        'country_id',
        'state_id',
        'municipality_id',
        'parishe_id',
        'inspection_unit_id',
        'expedient_id',
        'bussine_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public static function boot()
    {
        parent::boot();
        InspectionRequest::observe(new \App\Observers\InspectionRequestActionObserver());
    }

    /* public function getDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function setDateAttribute($value)
    {
        $this->attributes['date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    } */

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function municipality()
    {
        return $this->belongsTo(Municipality::class, 'municipality_id');
    }

    public function parishe()
    {
        return $this->belongsTo(Parish::class, 'parishe_id');
    }

    public function inspection_unit()
    {
        return $this->belongsTo(InspeccionUnit::class, 'inspection_unit_id');
    }

    public function bussine()
    {
        return $this->belongsTo(Busine::class, 'bussine_id');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
    public function expedient()
    {
        return $this->belongsTo(Expedient::class, 'expedient_id');
    }

    public function inspector()
    {
        return $this->hasOne(InspectionRequestUser::class, 'inspection_request_id', 'id');
    }
}
