<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuidelaborInsertion extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'guidelabor_insertions';

    public const DE_20_A_39_RADIO = [
        '1' => 'Si',
        '0' => 'No',
    ];

    public const DE_40_A_59_RADIO = [
        '1' => 'Si',
        '0' => 'No',
    ];

    public const DE_60_A_79_RADIO = [
        '1' => 'Si',
        '0' => 'No',
    ];

    public const DE_80_A_99_RADIO = [
        '1' => 'Si',
        '0' => 'No',
    ];

    public const DE_100_A_119_RADIO = [
        '1' => 'Si',
        '0' => 'No',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'ejecutivos',
        'empleados',
        'obreros',
        'total_nomina',
        'guide_inspection_id',
        'de_20_a_39',
        'de_40_a_59',
        'de_60_a_79',
        'de_80_a_99',
        'de_100_a_119',
        'supera_num_119',
        'ley_trabajadores',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function guide_inspection()
    {
        return $this->belongsTo(GuideInspection::class, 'guide_inspection_id');
    }
}
