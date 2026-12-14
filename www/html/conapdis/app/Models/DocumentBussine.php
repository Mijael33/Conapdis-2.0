<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Busine;
use \DateTimeInterface;
use Spatie\MediaLibrary\HasMedia;
use App\Models\DocumentRequirement;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\MediaCollections\Models\Media;



class DocumentBussine extends Model implements HasMedia
{
    //use HasAdvancedFilter;
    use SoftDeletes;
    use InteractsWithMedia;
    use HasFactory;


    public const APPROVED_SELECT = [
        'approved' => 'Aprobado',
        'refused'  => 'Rechazado',
        'pending'  => 'Pendiente',
    ];

    public $table = 'document_bussines';

    protected $dates = [
        'registration_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'status',
        'refused_reason',
        'registration_date',
        'document_requirement_id',
        'bussine_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public static function boot()
    {
        parent::boot();
        DocumentBussine::observe(new \App\Observers\DocumentBussineActionObserver());
    }

    public function getRegistrationDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }
    
    /* public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')->fit('crop', 50, 50);
        $this->addMediaConversion('preview')->fit('crop', 120, 120);
    } */
    /* public function setRegistrationDateAttribute($value)
    {
        $this->attributes['registration_date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    } */

    public function document_requirement()
    {
        return $this->belongsTo(DocumentRequirement::class, 'document_requirement_id');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function busine()
    {
        return $this->hasOne(Busine::class, 'id', 'bussine_id');
    }

    public function getFileAttribute()
    {
        return $this->getMedia('file')->last();
    }
}
