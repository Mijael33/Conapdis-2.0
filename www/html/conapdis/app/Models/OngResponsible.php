<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OngResponsible extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'ong_responsible';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'ong_id',
        'full_name',
        'identity_card',
        'email',
        'phone_1',
        'phone_2'
    ];

    public function ong()
	{
		return $this->belongsTo(Ong::class);
	}
}
