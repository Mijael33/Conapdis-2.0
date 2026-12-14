<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfInstitution extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_institutions';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gfam_socio_family_id',
        'is_required_institution',
        'name',
        'address',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'geographic_location',
        'contact_person',
        'post',
        'phone_number',
        'child_or_adolescent',
        'reason_for_Visit',
        'email',
        'observations',
        'user_id'
    ];
}
