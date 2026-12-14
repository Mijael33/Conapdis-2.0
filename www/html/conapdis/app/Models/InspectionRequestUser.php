<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionRequestUser extends Model
{
    use HasFactory;

    public $table = 'inspection_request_user';

    protected $fillable = [
        'user_id',
        'inspection_request_id',
        'date_inspection'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inspection_request()
    {
        return $this->belongsTo(InspectionRequest::class);
    }
}
