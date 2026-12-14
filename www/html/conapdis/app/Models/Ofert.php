<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ofert extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'oferts';

    const STATUS_ACTIVA = 'activa';
    const STATUS_INACTIVA = 'inactiva';

    protected $dates = [
        'fecha',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'empresa_id',
        'fecha',
        'ofert_position_id',
        'description',
        'requirements',
        'benefits',
        'quantity',
        'quantity_vacante_tem',
        'ofert_profession_id',
        'experience',
        'status'
    ];

    /**
     * Los valores permitidos para el campo status
     */
    public static $status_values = [
        self::STATUS_ACTIVA => 'Activa',
        self::STATUS_INACTIVA => 'Inactiva'
    ];

    /**
     * Relación con los postulantes
     */
    public function postulantes()
    {
    return $this->belongsToMany(User::class, 'oferts_postulations')
            ->withPivot('status', 'notes', 'rejection_reason')
                    ->withTimestamps();
    }

    /**
     * Verifica si un usuario ya está postulado a esta oferta
     */
    public function isPostulado(User $user)
    {
        return $this->postulantes()->where('user_id', $user->id)->exists();
    }

    /**
     * Obtener el valor formateado del status
     */
    public function getStatusLabelAttribute()
    {
        return self::$status_values[$this->status] ?? $this->status;
    }

    /**
     * Asegurarse de que la fecha se guarde en formato Y-m-d
     */
    public function setFechaAttribute($value)
    {
        $this->attributes['fecha'] = date('Y-m-d', strtotime($value));
    }
}
