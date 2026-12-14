<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfSocialReportFamilyGroup extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_social_report_family_groups';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_social_report_id',
        'first_name',
        'last_name',
        'age',
        'sexo_id',
        'relationship',
        'tipo_discapacidad_id',
        'occupation',
        'user_id',

    ];
    public function sexo()
    {
        return $this->belongsTo(\App\Models\Sexo::class, 'sexo_id');
    }
    public function discapacidad()
    {
        return $this->belongsTo(\App\Models\TipoDiscapacidad::class, 'tipo_discapacidad_id');
    }
}
