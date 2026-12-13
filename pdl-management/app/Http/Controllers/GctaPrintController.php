<?php

namespace App\Http\Controllers;

use App\Models\GctaComputation;
use App\Services\PdlPdfService;
use App\Services\GctaDecisionSupportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GctaPrintController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GENERATE COMPUTATION SHEET PDF
    |--------------------------------------------------------------------------
    */

    public function computationSheet(
        Request $request,
        GctaComputation $computation,
        PdlPdfService $pdfService,
        GctaDecisionSupportService $decisionSupport
    ) {
        $user = $request->user();

        // Records Officer authorization
        abort_unless(
            $user &&
            $user->role === 'records' &&
            $user->status === 'approved',
            403,
            'Unauthorized access.'
        );

        // Retrieve associated PDL
        $computation->load('pdl');

        abort_unless(
            $computation->pdl &&
            $computation->pdl->archived_at === null,
            404,
            'PDL record not found.'
        );

        // Require independent officer review
        abort_unless(
            $computation->status === 'reviewed' &&
            $computation->reviewed_by !== null &&
            $computation->reviewed_at !== null,
            403,
            'Independent computation review is required.'
        );

        // Check unresolved computation issues
        $analysis = $decisionSupport->analyze(
            $computation
        );

        abort_if(
            $analysis['warning_count'] > 0 ||
            $analysis['pending_count'] > 0,
            422,
            'Unresolved computation issues were detected.'
        );

        // Ensure the PDF service is implemented
        abort_unless(
            method_exists($pdfService, 'computationSheet'),
            501,
            'Computation Sheet PDF integration is not yet complete.'
        );

        // Generate original Computation Sheet PDF
        $pdf = $pdfService->computationSheet(
            $computation
        );

        // Record generation activity
        Log::info('GCTA computation sheet generated', [
            'actor_id' => $user->id,
            'record_id' => $computation->pdl_id,
            'computation_id' => $computation->id,
        ]);

        // Display PDF for preview, printing and downloading
        return response($pdf, 200, [

            'Content-Type' => 'application/pdf',

            'Content-Disposition' =>
                'inline; filename="computation-sheet.pdf"',

            'Cache-Control' =>
                'private, no-store, max-age=0',

            'X-Content-Type-Options' => 'nosniff',

            'Referrer-Policy' => 'no-referrer',

        ]);
    }
}
