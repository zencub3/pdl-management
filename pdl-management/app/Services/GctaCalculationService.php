<?php

namespace App\Services;

use InvalidArgumentException;

class GctaCalculationService
{
    public function getMonthlyRate(int $imprisonmentYear): int
    {
        if ($imprisonmentYear < 1) {
            throw new InvalidArgumentException(
                'Imprisonment year must be at least 1.'
            );
        }

        foreach (config('gcta.gcta_rates', []) as $rate) {

            $minimum = $rate['minimum_year'];

            $maximum = $rate['maximum_year'];

            if (
                $imprisonmentYear >= $minimum &&
                (
                    $maximum === null ||
                    $imprisonmentYear <= $maximum
                )
            ) {
                return (int) $rate['days_per_month'];
            }
        }

        throw new InvalidArgumentException(
            'No applicable GCTA rate was found.'
        );
    }

    public function calculateGcta(array $periods): array
    {
        $breakdown = [];
        $totalDays = 0;
        $totalMonths = 0;
        $usedYears = [];

        foreach ($periods as $period) {

            $year = filter_var(
                $period['imprisonment_year'] ?? null,
                FILTER_VALIDATE_INT
            );

            $months = filter_var(
                $period['qualifying_months'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($year === false || $year < 1) {
                throw new InvalidArgumentException(
                    'Invalid imprisonment year.'
                );
            }

            if (
                $months === false ||
                $months < 0 ||
                $months > 12
            ) {
                throw new InvalidArgumentException(
                    'Qualifying months must be between 0 and 12.'
                );
            }

            if (in_array($year, $usedYears, true)) {
                throw new InvalidArgumentException(
                    'Duplicate imprisonment year detected.'
                );
            }

            $usedYears[] = $year;

            $rate = $this->getMonthlyRate($year);

            $days = $months * $rate;

            $totalDays += $days;
            $totalMonths += $months;

            $breakdown[] = [
                'imprisonment_year' => $year,
                'qualifying_months' => $months,
                'monthly_rate' => $rate,
                'estimated_days' => $days,
            ];
        }

        return [
            'breakdown' => $breakdown,
            'total_qualifying_months' => $totalMonths,
            'estimated_gcta_days' => $totalDays,
            'rules_reference' => config('gcta.rules_reference'),
            'rules_version' => config('gcta.rules_version'),
            'status' => 'estimate_only',
        ];
    }

    public function calculateTastm(
        int $qualifyingMonths
    ): int {
        if ($qualifyingMonths < 0) {
            throw new InvalidArgumentException(
                'Qualifying months cannot be negative.'
            );
        }

        return $qualifyingMonths *
            (int) config('gcta.tastm_days_per_month');
    }
}
