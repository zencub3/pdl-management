<?php

namespace App\Http\Controllers;

use App\Models\GctaComputation;
use App\Services\GctaCalculationService;
use Illuminate\Http\Request;

class GctaEstimateController extends Controller
{
    public function show(GctaComputation $computation)
    {
        $this->authorizeAccess($computation);

        $computation->load('pdl');

        $estimate = null;
        $periods = [];

        return view('cpj.gcta.estimate', compact(
            'computation',
            'estimate',
            'periods'
        ));
    }

    public function calculate(
        Request $request,
        GctaComputation $computation,
        GctaCalculationService $calculator
    ) {
        $this->authorizeAccess($computation);

        $validated = $request->validate([

            'periods' => 'required|array|min:1|max:200',

            'periods.*.imprisonment_year' =>
                'required|integer|min:1|max:200|distinct',

            'periods.*.qualifying_months' =>
                'required|integer|min:0|max:12',

            'confirm_periods' => 'accepted',

        ]);

        $periods = $validated['periods'];

        $estimate = $calculator->calculateGcta(
            $periods
        );

        $computation->load('pdl');

        return view('cpj.gcta.estimate', compact(
            'computation',
            'estimate',
            'periods'
        ));
    }

    private function authorizeAccess(
        GctaComputation $computation
    ): void {
        $user = auth()->user();

        abort_unless(
            $user &&
            $user->role === 'records' &&
            $user->status === 'approved',
            403
        );

        abort_unless(
            $computation->pdl &&
            $computation->pdl->archived_at === null,
            404
        );

        abort_unless(
            $computation->status === 'draft',
            403,
            'Estimation is available for draft computations only.'
        );
    }
}
