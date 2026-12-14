<?php

namespace App\Models;

use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CertificateAbi extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'certificate_abis';

    const Created       = 'created';
    const ToSigned      = 'to_signed';
    const Signed        = 'signed';
    const Defeated      = 'defeated';

    protected $dates = [
        'date_certificate',
        'due_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'busine_id',
        'user_id_inspector_id',
        'date_certificate',
        'due_date',
        'number_certificate',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public static function boot()
    {
        parent::boot();
        CertificateAbi::observe(new \App\Observers\CertificateAbiActionObserver());
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function busine()
    {
        return $this->belongsTo(Busine::class, 'busine_id');
    }

    public function user_id_inspector()
    {
        return $this->belongsTo(User::class, 'user_id_inspector_id');
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'user_id_inspector_id');
    }

    public function getDateCertificateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setDateCertificateAttribute($value)
    {
        $this->attributes['date_certificate'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getDueDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setDueDateAttribute($value)
    {
        $this->attributes['due_date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }
}
