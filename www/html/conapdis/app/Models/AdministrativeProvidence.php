<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AdministrativeProvidence extends Model
{
    use HasFactory;

    public $table = 'administrative_providence';

    protected $dates = [
        'current_date',
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'correlativo',
        'current_date',
        'user_id',
        'busine_id',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function busine()
    {
        return $this->belongsTo(Busine::class, 'busine_id');
    }
}