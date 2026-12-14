<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Report;
use App\Models\ReporteColumnaIndexada;

class ReportColumnaIndexada extends Model
{
    protected $table = 'reportes_columnas_indexadas';
    protected $fillable = [
        'report_id', 'columna', 'alias', 'tipo_dato', 'es_filtro_rapido',
        'created_by', 'updated_by'
    ];

    protected $casts = [
        'es_filtro_rapido' => 'boolean',
    ];

    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
