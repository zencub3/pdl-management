<?php

namespace App\Http\Controllers;

use App\Models\DocumentGeneration;
use Illuminate\Http\Request;

class DocumentGenerationController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()?->role === 'records', 403);

        $validated = $request->validate([
            'search' => 'nullable|string|max:120',
            'type' => 'nullable|string|max:80',
            'status' => 'nullable|in:draft,reviewed',
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d|after_or_equal:from',
        ]);

        $generations = DocumentGeneration::query()
            ->with(['pdl', 'officer', 'computation'])
            ->when($validated['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('reference', 'like', "%{$search}%")
                        ->orWhereHas('pdl', fn ($pdl) => $pdl
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('surname', 'like', "%{$search}%")
                            ->orWhere('pdl_number', 'like', "%{$search}%"));
                });
            })
            ->when($validated['type'] ?? null, fn ($query, $type) => $query->where('document_type', $type))
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->where('verification_status', $status))
            ->when($validated['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($validated['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('cpj.documents.history', [
            'generations' => $generations,
            'filters' => $validated,
            'documents' => config('pdl_documents'),
        ]);
    }
}
