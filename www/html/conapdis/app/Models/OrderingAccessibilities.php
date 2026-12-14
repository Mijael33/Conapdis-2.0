<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderingAccessibilities extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'ordering_accessibilities';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'access_711',
        'access_712',
        'access_713',
        'access_714',
        'access_715',
        'access_716',
        'access_717',
        'access_718',
        'access_721',
        'access_722',
        'access_731',
        'access_732',
        'access_741',
        'access_742',
        'access_743',
        'access_744',
        'access_745',
        'access_746',
        'access_747',
        'access_748',
        'access_749',
        'access_7410',
        'access_7411',
        'access_7412',
        'access_74121',
        'access_74122',
        'access_74123',
        'access_74124',
        'access_74125',
        'access_74126',
        'access_74127',
        'access_74131',
        'access_74132',
        'access_74133',
        'access_74134',
        'access_74141',
        'access_74142',
        'access_74143',
        'access_74152',
        'access_74153',
        'pictograma',
        'guide_inspection_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];


    
}
