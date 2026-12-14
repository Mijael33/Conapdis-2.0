<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresidentaActivityLog extends Model
{
    protected $table = 'presidenta_activity_logs';

    protected $fillable = [
        'user_id',
        'method',
        'route_name',
        'url',
        'ip',
        'user_agent',
        'payload',
        'status_code',
    ];
}
