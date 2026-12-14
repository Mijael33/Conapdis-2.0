<?php

namespace App\Models;

use Hash;
use Carbon\Carbon;
use \DateTimeInterface;
use App\Models\Permission;
use Laravel\Sanctum\HasApiTokens;
use App\Models\AdRole;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use App\Http\Resources\Admin\BusineResource;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use SoftDeletes;
    use Notifiable;
    use HasFactory;
    use HasApiTokens;
    use HasRoles;

    public const TYPE_DOCUMENT_SELECT = [
        'cedula'   => 'Cédula',
        'passport' => 'Pasaporte',
    ];

    public const TYPE_RIF_SELECT = [
        [
            'label' => 'V',
            'value' => '1',
        ],
        [
            'label' => 'E',
            'value' => '2',
        ],
        [
            'label' => 'G',
            'value' => '3',
        ],
        [
            'label' => 'J',
            'value' => '4',
        ],
        [
            'label' => 'P',
            'value' => '5',
        ],
    ];

    public const TYPE_IDENTITY_CARD_SELECT = [
        [
            'label' => 'V',
            'value' => '1',
        ],
        [
            'label' => 'E',
            'value' => '2',
        ],
    ];

    public $table = 'fos_user';

    protected $hidden = [
        'remember_token',
        'password',
    ];

    protected $dates = [
        'email_verified_at',
        'birthdate',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'username',
        'username_canonical',
        'first_name',
    'initials',
        'last_name',
        'email',
        'email_canonical',
        'email_verified_at',
        'telefono',
        'enabled',
        'salt',
        'password',
        'last_login',
        'confirmation_token',
        'password_requested_at',
        'remember_token',
        'roles',
        'empresa_id',
        'role_id',
        'type_document',
        'cedula',
        'country_id',
        'id_estado',
        'municipality_id',
        'position_id',
        'parishe_id',
    'unidad_registro_id',
        'providence_administrative',
        'providence_date',
        'inspection_unit_id',
        'colour',
        'signature_path',
        'modulo_id',
        'ong_id',
        // 2FA
        'google2fa_secret',
        'google2fa_enabled',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $appends = ['is_busine'];

    protected $casts = [
        'google2fa_enabled' => 'boolean',
    ];

    public function getPerPage()
    {
        return 50;
    }

    public function getIsAdminAttribute()
    {
        return $this->role()->where('id', 1)->exists();
    }
    public function getIsBusineAttribute()
    {
        return ($this->role()->where('id', 10)->exists()) ? true : false;
    }

    public function getIsUserBusineAttribute()
    {
        return $this->busine()->count() > 0 ? true : false;
    }

    /* public function setSignaturePathAttribute($value)
    {
        $this->attributes['signature_path'] = $value;
    }

    public function getSignaturePathAttribute($value)
    {
        if ($value) {
            return public_path('uploads/' . $value);
        }
    } */

    public function userUserAlerts()
    {
        return $this->belongsToMany(UserAlert::class);
    }

    public function getEmailVerifiedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('panel.date_format') . ' ' . config('panel.time_format')) : null;
    }

    public function setEmailVerifiedAtAttribute($value)
    {
        $this->attributes['email_verified_at'] = $value ? Carbon::createFromFormat(config('panel.date_format') . ' ' . config('panel.time_format'), $value)->format('Y-m-d H:i:s') : null;
    }

    public function setPasswordAttribute($input)
    {
        if ($input) {
            $this->attributes['password'] = app('hash')->needsRehash($input) ? Hash::make($input) : $input;
        }
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function getBirthdateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setBirthdateAttribute($value)
    {
        $this->attributes['birthdate'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getProvidenceDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setProvidenceDateAttribute($value)
    {
        $this->attributes['providence_date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'id_estado');
    }

    public function municipality()
    {
        return $this->belongsTo(Municipality::class, 'municipality_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function parishe()
    {
        return $this->belongsTo(Parish::class, 'parishe_id');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function busine()
    {
        return $this->belongsTo(Busine::class, 'empresa_id');
    }

    public function inspection_unit()
    {
        return $this->belongsTo(InspeccionUnit::class, 'inspection_unit_id');
    }

    public function getRolesAttribute($value)
    {
        if (empty($value)) {
            return []; 
        }

        try {
            return unserialize($value);
        } catch (\Exception $e) {
            return [];
        }
    }

    public function addRole($role)
    {
        return $role;
        $this->roles[] = $role;

        return $this;
    }

    public function modulo()
    {
        return $this->belongsTo(Modulo::class, 'modulo_id');
    }

    // Relaciones agregadas para campos foráneos faltantes
    public function role_id_ref()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function ong()
    {
        return $this->belongsTo(Ong::class, 'ong_id');
    }

    public function unidadRegistro()
    {
        return $this->belongsTo(UnidadRegistro::class, 'unidad_registro_id');
    }
}
