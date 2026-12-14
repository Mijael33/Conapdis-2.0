<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permission extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'permissions';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'title',
        'name',
        'guard_name',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected static function booted()
    {
        static::saving(function (self $model) {
            // Normalizar slug y fijar guard por defecto
            if (isset($model->title)) {
                $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $model->title);
                $slug = strtolower($slug);
                $slug = preg_replace('/[^a-z0-9_\s]/', '', $slug);
                $slug = preg_replace('/\s+/', '_', $slug);
                $slug = preg_replace('/_+/', '_', $slug);
                $model->title = trim($slug, '_');
            }
            if (empty($model->guard_name)) {
                $model->guard_name = 'web';
            }
        });
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
