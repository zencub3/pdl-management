<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentGeneration extends Model
{
    protected $fillable = [
        'reference',
        'pdl_id',
        'document_type',
        'computation_id',
        'generated_by',
        'verification_status',
        'template_version',
    ];

    public function pdl()
    {
        return $this->belongsTo(Pdl::class);
    }

    public function computation()
    {
        return $this->belongsTo(GctaComputation::class);
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
