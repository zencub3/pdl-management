<?php

namespace App\Http\Controllers;

use App\Services\GctaExcelComparisonService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class GctaExcelComparisonController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DISPLAY COMPARISON PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->ensureRecordsOfficer();

        $result = null;

        $values = [
            'computation_date' => now('Asia/Manila')
                ->format('Y-m-d'),
        ];

        return view('cpj.gcta.excel-comparison', compact(
            'result',
            'values'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CALCULATE ORIGINAL EXCEL FORMULAS
    |--------------------------------------------------------------------------
    */

    public function calculate(
        Request $request,
        GctaExcelComparisonService $calculator
    ) {
        $this->ensureRecordsOfficer();

        $validated = $request->validate([

            'commitment_date' =>
                'required|date_format:Y-m-d|before_or_equal:computation_date',

            'computation_date' =>
                'required|date_format:Y-m-d|before_or_equal:' .
                now('Asia/Manila')->format('Y-m-d'),

            'tastm_months' =>
                'required|integer|min:0|max:2400',

            'tastm_years' =>
                'required|integer|min:0|max:200',

            'tastm_remaining_months' =>
                'required|integer|min:0|max:12',

            'tastm_remaining_days' =>
                'required|integer|min:0|max:31',

        ]);

        $values = $validated;

        try {

            $result = $calculator->calculateFromDates(

                $validated['commitment_date'],

                $validated['computation_date'],

                (int) $validated['tastm_months'],

                [

                    'years' =>
                        (int) $validated['tastm_years'],

                    'months' =>
                        (int) $validated['tastm_remaining_months'],

                    'days' =>
                        (int) $validated['tastm_remaining_days'],

                ]

            );

        } catch (InvalidArgumentException $exception) {

            return back()
                ->withErrors([
                    'computation_date' =>
                        $exception->getMessage(),
                ])
                ->withInput();

        }

        return view('cpj.gcta.excel-comparison', compact(
            'result',
            'values'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | RECORDS OFFICER AUTHORIZATION
    |--------------------------------------------------------------------------
    */

    private function ensureRecordsOfficer(): void
    {
        $user = auth()->user();

        abort_unless(
            $user &&
            $user->role === 'records' &&
            $user->status === 'approved',
            403
        );
    }
}
