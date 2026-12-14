<?php

namespace App\Models;

use App\Models\BusineStatus;
use App\Models\Busine;
use DateTimeInterface;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusineStatusProcess extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'busine_status_processes';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'busine_status_id',
        'busine_id',
        'start_date',
        'end_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function busine()
    {
        return $this->belongsTo(Busine::class, 'busine_id');
    }

    public function busine_status()
    {
        return $this->belongsTo(BusineStatus::class, 'busine_status_id');
    }
}
