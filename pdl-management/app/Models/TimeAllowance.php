<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeAllowance extends Model
{
    protected $fillable = [

        'gcta_computation_id',
        'allowance_type',
        'period_start',
        'period_end',
        'credited_days',

        // Supporting Information
        'reference_number',
        'description',
        'remarks',

        // Verification Information
        'status',
        'recorded_by',
        'verified_by',
        'verified_at',

    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'verified_at' => 'datetime',
        'credited_days' => 'integer',
    ];

    // Parent Computation
    public function computation()
    {
        return $this->belongsTo(
            GctaComputation::class,
            'gcta_computation_id'
        );
    }

    // Recording Officer
    public function recorder()
    {
        return $this->belongsTo(
            User::class,
            'recorded_by'
        );
    }

    // Verifying Officer
    public function verifier()
    {
        return $this->belongsTo(
            User::class,
            'verified_by'
        );
    }
}
