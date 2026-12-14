<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuideInspection extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'guide_inspections';

    protected $dates = [
        'date_inspection',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'num_guia',
        'nomenclature',
        'date_inspection',
        'inspection_unit_id',
        'inspection_request_id',
        'busine_id',
        'user_id',
        'name_admin_designe',
        'last_name_admin_designe',
        'identity_card_admin',
        'position_id',
        'people_disabilities',
        'phone_admin',
        'prefix_admin',
        'email_admin',
        'occupation_type_id',
        'expedient_id',
        'type_inspection',
        'parent_id',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getDateInspectionAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setDateInspectionAttribute($value)
    {
        $this->attributes['date_inspection'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function inspection_unit()
    {
        return $this->belongsTo(InspeccionUnit::class, 'inspection_unit_id');
    }

    public function inspection_request()
    {
        return $this->belongsTo(InspectionRequest::class, 'inspection_request_id');
    }

    public function busine()
    {
        return $this->belongsTo(Busine::class, 'busine_id');
    }

    public function user_id_inspector()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function occupation_type()
    {
        return $this->belongsTo(OccupationType::class, 'occupation_type_id');
    }

    public function expedient()
    {
        return $this->belongsTo(Expedient::class, 'expedient_id');
    }

    public function boleta()
    {
        return $this->belongsTo(OrderingBallot::class, 'guide_id');
    }

    public function guideObservation()
    {
        return $this->hasOne(GuideObservation::class, 'guide_inspection_id');
    }
}
