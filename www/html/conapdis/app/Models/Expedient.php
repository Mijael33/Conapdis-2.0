<?php

namespace App\Models;

use App\Models\State;
use App\Models\Busine;
use DateTimeInterface;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expedient extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'expedients';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'num_expedient',
        'busine_id',
        'state_id',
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

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
}
