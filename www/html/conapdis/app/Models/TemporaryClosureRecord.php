<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemporaryClosureRecord extends Model
{
    use HasFactory;

    protected $table = 'temporary_closure_records';

    protected $fillable = [
        'busine_id',
        'date',
        'correlative',
    ];

    public function busine()
    {
        return $this->belongsTo(Busine::class);
    }
}
