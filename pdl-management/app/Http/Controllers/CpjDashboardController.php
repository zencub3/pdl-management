<?php

namespace App\Http\Controllers;

use App\Models\DocumentGeneration;
use App\Models\GctaComputation;
use App\Models\Pdl;
use Illuminate\Http\Request;

class CpjDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()?->role !== 'records') {
            return view('cpj.dashboard');
        }

        $activePdls = Pdl::query()->whereNull('archived_at');

        return view('cpj.dashboard', [
            'registeredPdlCount' => (clone $activePdls)->count(),
            'recentAdmissions' => (clone $activePdls)
                ->with('creator')
                ->orderByDesc('admission_date')
                ->limit(5)
                ->get(),
            'generatedDocumentCount' => DocumentGeneration::query()->count(),
            'pendingReviewCount' => GctaComputation::query()
                ->whereHas('pdl', fn ($query) => $query->whereNull('archived_at'))
                ->where('status', 'draft')
                ->count(),
            'recentActivities' => DocumentGeneration::query()
                ->with(['pdl', 'officer'])
                ->latest()
                ->limit(8)
                ->get(),
            'documents' => config('pdl_documents'),
        ]);
    }
}
