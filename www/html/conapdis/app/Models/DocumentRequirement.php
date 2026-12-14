<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\DocumentBussine;

class DocumentRequirement extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'document_requirements';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'title',
        'description',
        'is_required',
        'is_active',
        'max_size_upload',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function document_bussine()
    {
        return $this->hasMany(DocumentBussine::class, 'bussine_id','document_requirement_id');
    }

    public function documentRequirement()
    {
        return $this->hasOne(DocumentBussine::class, 'document_requirement_id', 'id');
    }

    public function docBusineGet($busine_id)
    {
        return DocumentBussine::where('bussine_id', $busine_id)->where('document_requirement_id', $this->id)->first();
 
    }

    public function docBusine($busine_id)
    {
        $documentBussine = DocumentBussine::where('bussine_id', $busine_id)->where('document_requirement_id', $this->id)->first();
        
        if(isset($documentBussine)){
            return true;
        }

        return false;
    }
}
