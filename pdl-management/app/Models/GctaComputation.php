<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GctaComputation extends Model
{
    protected $fillable = [

        'pdl_id',
        'reference_number',

        // Case Information
        'case_number',
        'offense',
        'court',

        // Detention Information
        'admission_date',
        'commitment_date',
        'sentence_start_date',
        'computation_date',

        // Sentence Information
        'sentence_years',
        'sentence_months',
        'sentence_days',

        // Verified Information
        'verified_time_served_days',
        'verified_sentence_total_days',

        // Supporting Information
        'remarks',
        'supporting_reference',
        'rules_reference',

        // Verification
        'status',
        'prepared_by',
        'reviewed_by',
        'reviewed_at',

    ];

    protected $casts = [
        'admission_date' => 'date',
        'commitment_date' => 'date',
        'sentence_start_date' => 'date',
        'computation_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    // Associated PDL
    public function pdl()
    {
        return $this->belongsTo(Pdl::class);
    }

    // Associated Time Allowances
    public function allowances()
    {
        return $this->hasMany(TimeAllowance::class);
    }

    // Preparing Officer
    public function preparer()
    {
        return $this->belongsTo(
            User::class,
            'prepared_by'
        );
    }

    // Reviewing Officer
    public function reviewer()
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    // Verified CPI Records
    public function getRecordedCpiAttribute(): int
    {
        return (int) $this->allowances()
            ->where('allowance_type', 'CPI')
            ->where('status', 'verified')
            ->sum('credited_days');
    }

    // Verified GCTA Records
    public function getRecordedGctaAttribute(): int
    {
        return (int) $this->allowances()
            ->where('allowance_type', 'GCTA')
            ->where('status', 'verified')
            ->sum('credited_days');
    }

    // Verified TASTM Records
    public function getRecordedTastmAttribute(): int
    {
        return (int) $this->allowances()
            ->where('allowance_type', 'TASTM')
            ->where('status', 'verified')
            ->sum('credited_days');
    }

    // Number of Unverified Allowance Records
    public function getPendingAllowancesAttribute(): int
    {
        return $this->allowances()
            ->where('status', 'pending')
            ->count();
    }

    // Recorded Sentence Description
    public function getSentenceDescriptionAttribute(): string
    {
        if (
            $this->sentence_years === null &&
            $this->sentence_months === null &&
            $this->sentence_days === null
        ) {
            return 'Not recorded';
        }

        return implode(', ', [
            ($this->sentence_years ?? 0) . ' year(s)',
            ($this->sentence_months ?? 0) . ' month(s)',
            ($this->sentence_days ?? 0) . ' day(s)',
        ]);
    }
}
