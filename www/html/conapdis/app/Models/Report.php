<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'main_table',
        'selected_columns',
        'joins',
        'default_filters',
        'default_sort_by',
        'modulo_id',
        'is_active',
        'is_sql',
        'custom_sql',
        'sql_parameters',
        'sql_description',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'selected_columns' => 'array',
        'joins' => 'array',
        'default_filters' => 'array',
        'default_sort_by' => 'array',
        'is_active' => 'boolean',
        'is_sql' => 'boolean',
        'sql_parameters' => 'array',
    ];

    public function modulo()
    {
        return $this->belongsTo(Modulo::class); // Ajusta si tu modelo se llama diferente
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Relación temporalmente comentada para futura implementación
    // public function columnasIndexadas()
    // {
    //     return $this->hasMany(ReportColumnaIndexada::class, 'report_id');
    // }
}
