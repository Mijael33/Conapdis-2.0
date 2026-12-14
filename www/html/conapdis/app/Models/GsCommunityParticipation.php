<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GsCommunityParticipation extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'gs_community_participations';

    protected $fillable = [
        'gs_interpreter_id', 'participate_deaf_communities', 'which_community', 'time_spent',
        'participate_organization_federation', 'name_institution', 'community_member_learning',
        'name_community', 'name_university', 'association_member', 'name_association',
        'volunteering', 'time_volunteer', 'days_volunteer',
    ];

    public function gsInterpreter()
    {
        return $this->belongsTo(GsInterpreter::class);
    }
}
