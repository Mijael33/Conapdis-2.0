<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfBalance extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_balances';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_socioeconomic_id',
        'description',
        'type_balance',
        'type_origin',
        'monthly'
    ];
}
