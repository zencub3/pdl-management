<?php

namespace App\Services;

use App\Models\GctaComputation;

class GctaDecisionSupportService
{
    public function analyze(GctaComputation $computation): array
    {
        $warnings = [];

        $allowances = $computation->allowances()
            ->get();

        // Check missing case information
        if (blank($computation->case_number)) {
            $warnings[] = 'Criminal case number is missing.';
        }

        if (blank($computation->offense)) {
            $warnings[] = 'Charge or offense is missing.';
        }

        if (blank($computation->court)) {
            $warnings[] = 'Court information is missing.';
        }

        // Check detention information
        if (!$computation->admission_date) {
            $warnings[] = 'Admission date is missing.';
        }

        if (!$computation->commitment_date) {
            $warnings[] = 'Commitment date is missing.';
        }

        if (!$computation->sentence_start_date) {
            $warnings[] = 'Sentence start date requires confirmation.';
        }

        // Check computation information
        if (
            $computation->verified_sentence_total_days === null
        ) {
            $warnings[] =
                'Sentence duration requires verification.';
        }

        if (
            $computation->verified_time_served_days === null
        ) {
            $warnings[] =
                'Time served requires verification.';
        }

        // Check supporting documents
        if (blank($computation->supporting_reference)) {
            $warnings[] =
                'Supporting document reference is missing.';
        }

        if (blank($computation->rules_reference)) {
            $warnings[] =
                'Applicable legal rules reference is missing.';
        }

        // Summarize documented allowances
        $types = ['CPI', 'GCTA', 'TASTM'];

        $recorded = [];
        $verified = [];

        foreach ($types as $type) {

            $recorded[$type] = (int) $allowances
                ->where('allowance_type', $type)
                ->whereIn('status', ['pending', 'verified'])
                ->sum('credited_days');

            $verified[$type] = (int) $allowances
                ->where('allowance_type', $type)
                ->where('status', 'verified')
                ->sum('credited_days');

        }

        // Pending allowance records
        $pendingCount = $allowances
            ->where('status', 'pending')
            ->count();

        if ($pendingCount > 0) {
            $warnings[] =
                'There are ' . $pendingCount .
                ' allowance record(s) awaiting verification.';
        }

        // Check supporting references
        foreach ($allowances as $allowance) {

            if ($allowance->status === 'rejected') {
                continue;
            }

            if (blank($allowance->reference_number)) {

                $warnings[] =
                    'An allowance entry has no supporting reference.';

            }

            if (
                !$allowance->period_start ||
                !$allowance->period_end
            ) {

                $warnings[] =
                    'An allowance entry has incomplete period information.';

            } elseif (
                $allowance->period_end->lt(
                    $allowance->period_start
                )
            ) {

                $warnings[] =
                    'An allowance entry contains an invalid date range.';

            } elseif (
                $allowance->period_end->gt(
                    $computation->computation_date
                )
            ) {

                $warnings[] =
                    'An allowance entry exceeds the computation date.';

            }

        }

        // Check overlapping periods of the same type
        $active = $allowances
            ->whereIn('status', ['pending', 'verified'])
            ->values();

        for ($i = 0; $i < $active->count(); $i++) {

            for ($j = $i + 1; $j < $active->count(); $j++) {

                $first = $active[$i];
                $second = $active[$j];

                if (
                    $first->allowance_type !==
                    $second->allowance_type
                ) {
                    continue;
                }

                if (
                    !$first->period_start ||
                    !$first->period_end ||
                    !$second->period_start ||
                    !$second->period_end
                ) {
                    continue;
                }

                if (
                    $first->period_start->lte(
                        $second->period_end
                    ) &&
                    $first->period_end->gte(
                        $second->period_start
                    )
                ) {

                    $warnings[] =
                        'Overlapping ' .
                        $first->allowance_type .
                        ' allowance periods detected.';

                }

            }

        }

        $warnings = array_values(
            array_unique($warnings)
        );

        return [

            'recorded_cpi' => $recorded['CPI'],
            'recorded_gcta' => $recorded['GCTA'],
            'recorded_tastm' => $recorded['TASTM'],

            'verified_cpi' => $verified['CPI'],
            'verified_gcta' => $verified['GCTA'],
            'verified_tastm' => $verified['TASTM'],

            'pending_count' => $pendingCount,

            'warning_count' => count($warnings),

            'warnings' => $warnings,

            'status' => empty($warnings)
                ? 'Ready for administrative review'
                : 'Requires further verification',

        ];
    }
}
