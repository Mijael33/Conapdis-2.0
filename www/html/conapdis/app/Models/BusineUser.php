<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusineUser extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'busine_user';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];


    protected $fillable = [
        'user_id',
        'busine_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function busine()
    {
        return $this->belongsTo(Busine::class, 'busine_id');
    }

    
}
