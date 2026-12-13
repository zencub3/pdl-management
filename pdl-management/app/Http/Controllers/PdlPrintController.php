<?php

namespace App\Http\Controllers;

use App\Models\Pdl;
use App\Models\DocumentGeneration;
use App\Services\PdlPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class PdlPrintController extends Controller
{
    public function index()
    {
        $documents = config('pdl_documents');

        return view(
            'cpj.documents.index',
            compact('documents')
        );
    }

    public function search(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
        ]);

        $search = trim($request->input('q') ?? '');

        if (mb_strlen($search) < 2) {
            return response()->json([])
                ->header('Cache-Control', 'no-store');
        }

        $pdls = Pdl::query()
            ->whereNull('archived_at')
            ->where(function ($query) use ($search) {

                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('surname', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('nickname', 'like', "%{$search}%")
                    ->orWhere('pdl_number', 'like', "%{$search}%")
                    ->orWhereRaw(
                        "first_name || ' ' || surname LIKE ?",
                        ["%{$search}%"]
                    )
                    ->orWhereRaw(
                        "first_name || ' ' || COALESCE(middle_name || ' ', '') || surname LIKE ?",
                        ["%{$search}%"]
                    );

            })
            ->orderBy('surname')
            ->limit(10)
            ->get();

        return response()->json(
            $pdls->map(fn ($pdl) => [

                'id' => $pdl->id,
                'name' => $pdl->full_name,
                'pdl_number' => $pdl->pdl_number,

                'preview_url' => route(
                    'cpj.documents.registration',
                    $pdl
                ),

            ])->values()
        )->header('Cache-Control', 'no-store');
    }

    public function registration(
        Request $request,
        Pdl $pdl,
        PdlPdfService $pdfService
    ) {
        return $this->generate(
            $request,
            $pdl,
            'inmate-profile',
            $pdfService
        );
    }

    public function generate(
        Request $request,
        Pdl $pdl,
        string $type,
        PdlPdfService $pdfService
    ) {
        abort_unless(
            $request->user()?->role === 'records' &&
            $request->user()?->status === 'approved',
            403
        );

        abort_if($pdl->archived_at !== null, 404);

        $documents = config('pdl_documents', []);

        abort_unless(
            isset($documents[$type]),
            404,
            'Document type not found.'
        );

        $document = $documents[$type];

        abort_unless(
            $document['enabled'],
            403,
            'This document is not yet available.'
        );

        $pdf = match ($type) {

            'inmate-profile' =>
                $pdfService->registration($pdl),

            'prisoners-impression' =>
                $pdfService->prisonersImpression($pdl),

            'manipesto-ng-detenido' =>
                $pdfService->manifesto($pdl),

            'certificate-of-detention' =>
                $pdfService->certificateOfDetention($pdl),

            default =>
                abort(501, 'Document mapping is not implemented.'),

        };

        $generation = DocumentGeneration::create([
            'reference' => (string) Str::uuid(),
            'pdl_id' => $pdl->id,
            'document_type' => $type,
            'generated_by' => $request->user()->id,
            'verification_status' => 'draft',
            'template_version' => $document['template_version'] ?? 'original-pdf-v1',
        ]);

        Log::info('PDL document generated', [
            'actor_id' => $request->user()->id,
            'record_id' => $pdl->id,
            'document_type' => $type,
            'generation_reference' => $generation->reference,
        ]);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' =>
                'inline; filename="' . $document['file'] . '"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }
}
