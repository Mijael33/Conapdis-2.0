<?php

namespace App\Models;

use Carbon\Carbon;
use DateTimeInterface;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use App\Observers\PaymentActionObserver;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'payments';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'module_id',
        'amount',
        'status',
        'concept',
        'phone',
        'first_name',
        'last_name',
        'email',
        'bank_name',
        'method_payment',
        'capture',
        'payable_id',
        'payable_type',
        // Campos de pago móvil
        'banco_orig',
        'fecha_movimiento',
        'hora_movimiento',
        'nro_referencia',
        'phone_orig',
        'phone_dest',
        'descripcion',
        'refpk',
    ];

    /* public static function boot()
    {
        parent::boot();
        Payment::observe(new PaymentActionObserver());
    } */

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function module()
    {
        return $this->belongsTo(Modulo::class, 'module_id');
    }

    public function getStatusTextAttribute()
    {
        return [
            'pending' => 'Pendiente',
            'processing' => 'Procesando',
            'paid' => 'Pagado'
        ][$this->status] ?? $this->status;
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Relación polimórfica
    public function payable()
    {
        return $this->morphTo();
    }
} 