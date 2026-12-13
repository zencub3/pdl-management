<?php

use App\Services\GctaExcelComparisonService;
test('legacy Excel rate thresholds remain explicit comparison logic', function () {
    $calculator = new GctaExcelComparisonService();

    expect($calculator->getExcelRate(35))->toBe(20)
        ->and($calculator->getExcelRate(36))->toBe(23)
        ->and($calculator->getExcelRate(60))->toBe(25)
        ->and($calculator->getExcelRate(132))->toBe(30);
});

test('date comparison rejects malformed and reversed dates', function () {
    $calculator = new GctaExcelComparisonService();

    expect(fn () => $calculator->calculateDuration('2026-02-30', '2026-03-01'))
        ->toThrow(InvalidArgumentException::class)
        ->and(fn () => $calculator->calculateDuration('2026-03-01', '2026-02-28'))
        ->toThrow(InvalidArgumentException::class);
});

test('GCTA and TASTAM Excel arithmetic is returned as comparison only', function () {
    $result = (new GctaExcelComparisonService())->calculate(
        5,
        0,
        0,
        12,
        ['years' => 0, 'months' => 6, 'days' => 0],
    );

    expect($result['gcta_rate'])->toBe(25)
        ->and($result['gcta_days'])->toBe(1500)
        ->and($result['tastm_days'])->toBe(180)
        ->and($result['status'])->toBe('legacy_comparison_only');
});
