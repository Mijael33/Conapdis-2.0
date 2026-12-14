<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SingleRegistration extends Model
{
    protected $table = 'single_registration';

    protected $fillable = [
        'busine_id',
        'company_name',
        'rif',
        'status',
        'total_amount',
    ];

    public function busine()
    {
        return $this->belongsTo(Busine::class, 'busine_id');
    }
}
