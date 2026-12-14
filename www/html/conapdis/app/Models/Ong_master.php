<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ong extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'ong';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'name',
        'type',
        'type_rif_id',
        'rif',
        'object',
        'company_name',
        'state_id',
        'municipality_id',
        'parishe_id',
        'address',
        'phone_1',
        'phone_2',
        'took',
        'folio',
        'number',
        'year',
    ];

    public function beneficiary()
	{
		return $this->hasMany(OngBeneficiary::class);
	}

	public function responsible()
	{
		return $this->hasMany(OngResponsible::class);
	}

	    // Relación con la tabla pivot help_ong
    public function helpOngs()
    {
        return $this->hasMany(HelpOng::class, 'ong_id');
    }

    // Relación con la tabla helps a través de la tabla pivot help_ong
    public function helps()
    {
        return $this->hasManyThrough(Help::class, HelpOng::class, 'ong_id', 'id', 'id', 'help_id');
    }

    // Relación con la tabla help_specific a través de la tabla pivot help_ong
    public function helpSpecifics()
    {
        return $this->hasManyThrough(HelpSpecific::class, HelpOng::class, 'ong_id', 'id', 'id', 'help_specific_id');
    }
}
