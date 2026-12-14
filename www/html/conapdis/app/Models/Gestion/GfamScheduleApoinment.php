<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfamScheduleApoinment extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gfam_schedule_apoinments';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'date',
        'title',
        'type_appoinment',
        'gfam_pcd_advices_id',
        'social_worker_id',
        'hour'
    ];

    public function pcd()
    {
        return $this->belongsTo(GfamPcdAdvices::class, 'gfam_pcd_advices_id');
    }
}
