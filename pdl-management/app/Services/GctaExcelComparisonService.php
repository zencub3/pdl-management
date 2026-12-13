<?php

namespace App\Services;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

class GctaExcelComparisonService
{
    /*
    |--------------------------------------------------------------------------
    | ORIGINAL EXCEL GCTA FORMULA
    |--------------------------------------------------------------------------
    */

    public function getExcelRate(int $months): int
    {
        if ($months < 0) {
            throw new InvalidArgumentException(
                'Months cannot be negative.'
            );
        }

        return match (true) {
            $months >= 132 => 30,
            $months >= 60 => 25,
            $months >= 36 => 23,
            default => 20,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | EXCEL DAYS CONVERSION
    |--------------------------------------------------------------------------
    */

    public function convertDays(int $days): array
    {
        if ($days < 0) {
            throw new InvalidArgumentException(
                'Days cannot be negative.'
            );
        }

        $years = intdiv($days, 365);

        $remaining = $days - ($years * 365);

        $months = intdiv($remaining, 30);

        $remainingDays = $remaining - ($months * 30);

        return [
            'years' => $years,
            'months' => $months,
            'days' => $remainingDays,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | EXCEL DURATION ADDITION
    |--------------------------------------------------------------------------
    */

    public function combineDurations(
        array ...$durations
    ): array {
        $years = 0;
        $months = 0;
        $days = 0;

        foreach ($durations as $duration) {

            $years += $duration['years'];

            $months += $duration['months'];

            $days += $duration['days'];

        }

        $months += intdiv($days, 30);

        $days %= 30;

        $years += intdiv($months, 12);

        $months %= 12;

        return [
            'years' => $years,
            'months' => $months,
            'days' => $days,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | AUTOMATIC DATE DIFFERENCE
    |--------------------------------------------------------------------------
    */

    public function calculateDuration(
        string $commitmentDate,
        string $computationDate
    ): array {
        $timezone = new DateTimeZone('Asia/Manila');

        $start = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $commitmentDate,
            $timezone
        );

        $end = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $computationDate,
            $timezone
        );

        if (
            !$start ||
            !$end ||
            $start->format('Y-m-d') !== $commitmentDate ||
            $end->format('Y-m-d') !== $computationDate
        ) {
            throw new InvalidArgumentException(
                'Invalid computation dates.'
            );
        }

        if ($end < $start) {
            throw new InvalidArgumentException(
                'Computation date cannot precede commitment date.'
            );
        }

        $startDay = (int) $start->format('j');
        $endDay = (int) $end->format('j');

        $totalMonths =
            (
                (int) $end->format('Y') -
                (int) $start->format('Y')
            ) * 12;

        $totalMonths +=
            (int) $end->format('n') -
            (int) $start->format('n');

        if ($endDay < $startDay) {
            $totalMonths--;
        }

        $years = intdiv($totalMonths, 12);

        $months = $totalMonths % 12;

        $warnings = [];

        if ($endDay >= $startDay) {

            $days = $endDay - $startDay;

        } else {

            $previousMonth = $end->modify(
                'first day of previous month'
            );

            $daysInPreviousMonth =
                (int) $previousMonth->format('t');

            $days =
                $daysInPreviousMonth -
                $startDay +
                $endDay;

            if ($days < 0) {
                throw new InvalidArgumentException(
                    'This date combination requires manual ' .
                    'Excel DATEDIF comparison.'
                );
            }

        }

        if ($startDay >= 29 || $endDay >= 29) {

            $warnings[] =
                'Month-end dates require additional ' .
                'Excel DATEDIF verification.';

        }

        return [

            'commitment_date' => $commitmentDate,

            'computation_date' => $computationDate,

            'years' => $years,

            'months' => $months,

            'days' => $days,

            'total_months' => $totalMonths,

            'warnings' => $warnings,

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | WORKBOOK FORMULA COMPARISON
    |--------------------------------------------------------------------------
    */

    public function calculate(
        int $years,
        int $months,
        int $days,
        int $tastmMonths,
        array $manualTastm
    ): array {
        if (
            $years < 0 ||
            $years > 200 ||
            $months < 0 ||
            $months > 11 ||
            $days < 0 ||
            $days > 31 ||
            $tastmMonths < 0 ||
            $tastmMonths > 2400
        ) {
            throw new InvalidArgumentException(
                'Invalid duration information.'
            );
        }

        $limits = [
            'years' => 200,
            'months' => 12,
            'days' => 31,
        ];

        foreach ($limits as $key => $maximum) {

            if (
                !isset($manualTastm[$key]) ||
                !is_int($manualTastm[$key]) ||
                $manualTastm[$key] < 0 ||
                $manualTastm[$key] > $maximum
            ) {
                throw new InvalidArgumentException(
                    'Invalid manual TASTAM duration.'
                );
            }

        }

        // C13:E13 - Original Excel elapsed duration
        $cpi = [
            'years' => $years,
            'months' => $months,
            'days' => $days,
        ];

        // C14 - Total completed months
        $totalMonths = ($years * 12) + $months;

        // C15 - Original Excel GCTA formula
        $rate = $this->getExcelRate($totalMonths);

        $gctaDays = $totalMonths * $rate;

        // C16:E16 - GCTA conversion
        $gcta = $this->convertDays($gctaDays);

        // C17:E17 - CPI + GCTA
        $cpiGcta = $this->combineDurations(
            $cpi,
            $gcta
        );

        // C19:C21 - TASTAM computation
        $tastmRate = 15;

        $tastmDays = $tastmMonths * $tastmRate;

        // Calculated TASTAM conversion for comparison
        $convertedTastm = $this->convertDays(
            $tastmDays
        );

        // C25:E25 - Original combined durations
        $combined = $this->combineDurations(
            $cpi,
            $gcta,
            $manualTastm
        );

        $warnings = [];

        if ($manualTastm !== $convertedTastm) {

            $warnings[] =
                'Manually entered TASTAM duration differs ' .
                'from the converted TASTAM day calculation.';

        }

        if ($tastmMonths > $totalMonths) {

            $warnings[] =
                'TASTAM months exceed the recorded duration.';

        }

        return [

            'source' => '5IN1.xlsx - Computation',

            'method' => 'Original Excel Formula Comparison',

            'cpi' => $cpi,

            'total_months' => $totalMonths,

            'gcta_rate' => $rate,

            'gcta_days' => $gctaDays,

            'gcta' => $gcta,

            'cpi_gcta' => $cpiGcta,

            'tastm_rate' => $tastmRate,

            'tastm_months' => $tastmMonths,

            'tastm_days' => $tastmDays,

            'converted_tastm' => $convertedTastm,

            'manual_tastm' => $manualTastm,

            'combined' => $combined,

            'warnings' => $warnings,

            'status' => 'legacy_comparison_only',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | COMPUTATION FROM AUTOMATIC DATE DIFFERENCE
    |--------------------------------------------------------------------------
    */

    public function calculateFromDates(
        string $commitmentDate,
        string $computationDate,
        int $tastmMonths,
        array $manualTastm
    ): array {
        $duration = $this->calculateDuration(
            $commitmentDate,
            $computationDate
        );

        $result = $this->calculate(

            $duration['years'],

            $duration['months'],

            $duration['days'],

            $tastmMonths,

            $manualTastm

        );

        $result['duration'] = $duration;

        $result['warnings'] = array_values(
            array_unique(
                array_merge(
                    $result['warnings'],
                    $duration['warnings']
                )
            )
        );

        return $result;
    }
}
