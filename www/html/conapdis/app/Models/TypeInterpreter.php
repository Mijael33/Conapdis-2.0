<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TypeInterpreter extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'type_interpretes';

    protected $fillable = ['name'];

    
}
