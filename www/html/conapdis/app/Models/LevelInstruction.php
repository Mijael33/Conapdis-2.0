<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LevelInstruction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name'];

    public function gsInterpreterEducationals()
    {
        return $this->hasMany(GsInterpreterEducational::class);
    }
}
