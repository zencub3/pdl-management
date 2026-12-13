<?php

namespace App\Http\Controllers;

use App\Models\GctaComputation;
use App\Models\TimeAllowance;
use App\Services\GctaDecisionSupportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class GctaReviewController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | REVIEW INDIVIDUAL TIME ALLOWANCE
    |--------------------------------------------------------------------------
    */

    public function reviewAllowance(
        Request $request,
        GctaComputation $computation,
        TimeAllowance $allowance
    ) {
        $this->ensureReviewer($request);

        $validated = $request->validate([
            'decision' => [
                'required',
                Rule::in(['verified', 'rejected']),
            ],

            'review_remarks' => 'required|string|min:5|max:2000',

            'confirm_review' => 'accepted',
        ]);

        DB::transaction(function () use (
            $request,
            $computation,
            $allowance,
            $validated
        ) {

            $computation = GctaComputation::query()
                ->lockForUpdate()
                ->findOrFail($computation->id);

            $this->ensureDraft($computation);

            $allowance = $computation->allowances()
                ->lockForUpdate()
                ->findOrFail($allowance->id);

            abort_unless(
                $allowance->status === 'pending',
                409,
                'This allowance has already been reviewed.'
            );

            abort_if(
                (int) $allowance->recorded_by ===
                (int) $request->user()->id,
                403,
                'You cannot verify your own allowance entry.'
            );

            $updated = TimeAllowance::query()
                ->whereKey($allowance->id)
                ->where('status', 'pending')
                ->update([
                    'status' => $validated['decision'],
                    'review_remarks' => $validated['review_remarks'],
                    'verified_by' => $request->user()->id,
                    'verified_at' => now(),
                ]);

            abort_unless(
                $updated === 1,
                409,
                'The allowance was modified by another officer.'
            );

            Log::info('GCTA allowance reviewed', [
                'actor_id' => $request->user()->id,
                'computation_id' => $computation->id,
                'allowance_id' => $allowance->id,
                'decision' => $validated['decision'],
            ]);

        });

        return back()->with(
            'success',
            'Allowance review recorded successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FINALIZE ADMINISTRATIVE COMPUTATION REVIEW
    |--------------------------------------------------------------------------
    */

    public function finalize(
        Request $request,
        GctaComputation $computation,
        GctaDecisionSupportService $decisionSupport
    ) {
        $this->ensureReviewer($request);

        $validated = $request->validate([
            'review_remarks' => 'required|string|min:5|max:2000',
            'confirm_review' => 'accepted',
        ]);

        DB::transaction(function () use (
            $request,
            $computation,
            $decisionSupport,
            $validated
        ) {

            $computation = GctaComputation::query()
                ->lockForUpdate()
                ->findOrFail($computation->id);

            $this->ensureDraft($computation);

            abort_if(
                (int) $computation->prepared_by ===
                (int) $request->user()->id,
                403,
                'You cannot finalize your own computation.'
            );

            $analysis = $decisionSupport->analyze(
                $computation
            );

            abort_if(
                $analysis['pending_count'] > 0,
                422,
                'Review all pending allowance records first.'
            );

            abort_if(
                $analysis['warning_count'] > 0,
                422,
                'Resolve all detected issues before finalizing.'
            );

            $updated = GctaComputation::query()
                ->whereKey($computation->id)
                ->where('status', 'draft')
                ->update([
                    'status' => 'reviewed',
                    'review_remarks' => $validated['review_remarks'],
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                ]);

            abort_unless(
                $updated === 1,
                409,
                'The computation was modified by another officer.'
            );

            Log::info('GCTA computation reviewed', [
                'actor_id' => $request->user()->id,
                'computation_id' => $computation->id,
            ]);

        });

        return redirect()
            ->route('cpj.gcta.show', $computation)
            ->with(
                'success',
                'Administrative computation review completed.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | AUTHORIZATION
    |--------------------------------------------------------------------------
    */

    private function ensureReviewer(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user &&
            $user->role === 'records' &&
            $user->status === 'approved' &&
            (bool) $user->can_review_gcta,
            403,
            'You are not authorized to review GCTA records.'
        );
    }

    private function ensureDraft(
        GctaComputation $computation
    ): void {
        abort_unless(
            $computation->pdl &&
            $computation->pdl->archived_at === null,
            404
        );

        abort_unless(
            $computation->status === 'draft',
            403,
            'This computation is no longer editable.'
        );
    }
}
