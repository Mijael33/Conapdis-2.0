<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\TiposAyudaTecnica;

class HelpOng extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'help_ong';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'ong_id',
        'help_id',
        'help_specific_id',
        'tipo_ayuda_tecnica_id'
    ];

    public function helpGlobal() {
        return $this->belongsTo(Help::class, 'help_id'); // Ajusta la clave foránea si es diferente
    }

    public function helpSpecific() {
        return $this->belongsTo(HelpSpecific::class, 'help_specific_id'); // Ajusta la clave foránea si es diferente
    }

    public function tipoAyuda() {
        return $this->belongsTo(TiposAyudaTecnica::class, 'tipo_ayuda_tecnica_id', 'id');
    }
}
