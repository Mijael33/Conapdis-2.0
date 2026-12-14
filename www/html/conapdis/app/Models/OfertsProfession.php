<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfertsProfession extends Model
{
    use HasFactory;
    use SoftDeletes;    

    protected $table = 'oferts_profession';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    
    protected $fillable = [
        'description',
        'status',
        
    ];
}
