<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OngBeneficiary extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'ong_beneficiary';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'ong_id',
        'identity_card',
        'first_name',
        'last_name',
        'sex_id',
        'birthdate',
        'phone_1',
        'phone_2',
        'email',
        'tipo_discapacidad_general_id',
        'certificate_number',
        'technical_help_id'
    ];

    public function ong()
    {
        return $this->hasMany(Ong::class);
    }
}
