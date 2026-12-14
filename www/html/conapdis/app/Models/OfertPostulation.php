<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfertPostulation extends Model
{
    use SoftDeletes;
    protected $table = 'oferts_postulations';

    protected $fillable = [
        'user_id',
        'ofert_id',
        'status',
        'notes',
        'rejection_reason'
    ];

    protected $dates = [
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    /**
     * Get the user that owns the postulation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the ofert that owns the postulation.
     */
    public function ofert(): BelongsTo
    {
        return $this->belongsTo(Ofert::class);
    }
} 