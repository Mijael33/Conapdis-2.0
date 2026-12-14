<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingPayment extends Model
{
    protected $table = 'pending_payments';

    protected $fillable = [
        'busine_id',
        'payable_type',
        'payable_id',
        'module_id',
        'description',
        'amount',
        'status',
    ];

    public function payable()
    {
        return $this->morphTo();
    }

    public function busine()
    {
        return $this->belongsTo(Busine::class, 'busine_id');
    }
}
