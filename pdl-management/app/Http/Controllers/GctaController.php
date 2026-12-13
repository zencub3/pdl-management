<?php

namespace App\Http\Controllers;

use App\Services\GctaDecisionSupportService;
use App\Models\Pdl;
use App\Models\GctaComputation;
use App\Models\TimeAllowance;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class GctaController extends Controller
{
    // Display computation history
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $computations = GctaComputation::query()
            ->with('pdl')
            ->whereHas('pdl', function ($query) {
                $query->whereNull('archived_at');
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('reference_number', 'like', "%{$search}%")
                        ->orWhereHas('pdl', function ($pdl) use ($search) {
                            $pdl->where('first_name', 'like', "%{$search}%")
                                ->orWhere('surname', 'like', "%{$search}%")
                                ->orWhere('pdl_number', 'like', "%{$search}%")
                                ->orWhereRaw(
                                    "first_name || ' ' || surname LIKE ?",
                                    ["%{$search}%"]
                                );
                        });
                });
            })
            ->latest('computation_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('cpj.gcta.index', compact(
            'computations',
            'search'
        ));
    }

    // Display new computation form
    public function create(Request $request)
    {
        $pdl = null;

        if ($request->filled('pdl_id')) {
            $pdl = Pdl::whereNull('archived_at')
                ->findOrFail($request->input('pdl_id'));
        }

        return view('cpj.gcta.create', compact('pdl'));
    }

    // Save new computation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pdl_id' => [
                'required',
                Rule::exists('pdls', 'id')
                    ->whereNull('archived_at'),
            ],

            'case_number' => 'nullable|string|max:255',
            'offense' => 'nullable|string|max:2000',
            'court' => 'nullable|string|max:255',

            'sentence_start_date' => 'nullable|date|before_or_equal:computation_date',
            'computation_date' => 'required|date|before_or_equal:today',

            'sentence_years' => 'nullable|integer|min:0|max:200',
            'sentence_months' => 'nullable|integer|min:0|max:11',
            'sentence_days' => 'nullable|integer|min:0|max:31',

            'verified_time_served_days' => 'nullable|integer|min:0',
            'verified_sentence_total_days' => 'nullable|integer|min:0',

            'supporting_reference' => 'nullable|string|max:2000',
            'rules_reference' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:2000',
        ]);

        $pdl = Pdl::whereNull('archived_at')
            ->findOrFail($validated['pdl_id']);

        $validated['reference_number'] =
            'GCTA-' . now()->format('Y') . '-' .
            strtoupper((string) Str::ulid());

        $validated['admission_date'] = $pdl->admission_date;
        $validated['commitment_date'] = $pdl->commitment_date;

        $validated['prepared_by'] = $request->user()->id;
        $validated['status'] = 'draft';

        $computation = GctaComputation::create($validated);

        Log::info('GCTA draft created', [
            'actor_id' => $request->user()->id,
            'computation_id' => $computation->id,
        ]);

        return redirect()
            ->route('cpj.gcta.show', $computation)
            ->with('success', 'Computation draft created successfully.');
    }

    // Display computation details
    
    public function show(
        GctaComputation $computation,
        GctaDecisionSupportService $decisionSupport
    ) {
        $this->ensureActivePdl($computation);

        $computation->load([
            'pdl',
            'allowances',
            'preparer',
            'reviewer',
        ]);

        $analysis = $decisionSupport->analyze(
            $computation
        );

        return view('cpj.gcta.show', compact(
            'computation',
            'analysis'
        ));
    }


    // Display edit form
    public function edit(GctaComputation $computation)
    {
        $this->ensureEditable($computation);

        $computation->load('pdl');

        return view('cpj.gcta.edit', compact('computation'));
    }

    // Update computation draft
    public function update(
        Request $request,
        GctaComputation $computation
    ) {
        $this->ensureEditable($computation);

        $validated = $request->validate([
            'case_number' => 'nullable|string|max:255',
            'offense' => 'nullable|string|max:2000',
            'court' => 'nullable|string|max:255',

            'sentence_start_date' => 'nullable|date|before_or_equal:computation_date',
            'computation_date' => 'required|date|before_or_equal:today',

            'sentence_years' => 'nullable|integer|min:0|max:200',
            'sentence_months' => 'nullable|integer|min:0|max:11',
            'sentence_days' => 'nullable|integer|min:0|max:31',

            'verified_time_served_days' => 'nullable|integer|min:0',
            'verified_sentence_total_days' => 'nullable|integer|min:0',

            'supporting_reference' => 'nullable|string|max:2000',
            'rules_reference' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:2000',
        ]);

        if ($computation->allowances()->exists()) {
            return back()
                ->withErrors([
                    'computation' =>
                        'Create a new computation when changing a draft that already contains allowance records.',
                ])
                ->withInput();
        }

        $computation->update($validated);

        Log::info('GCTA draft updated', [
            'actor_id' => $request->user()->id,
            'computation_id' => $computation->id,
        ]);

        return redirect()
            ->route('cpj.gcta.show', $computation)
            ->with('success', 'Computation draft updated.');
    }

    // Record a documented time allowance
    public function addAllowance(
        Request $request,
        GctaComputation $computation
    ) {
        $this->ensureEditable($computation);

        $validated = $request->validate([
            'allowance_type' => [
                'required',
                Rule::in(['CPI', 'GCTA', 'TASTM']),
            ],

            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start|before_or_equal:'
                . $computation->computation_date->format('Y-m-d'),

            'credited_days' => 'required|integer|min:1|max:100000',

            'reference_number' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'remarks' => 'nullable|string|max:2000',
        ]);

        // Prevent overlapping entries of the same type
        // within this computation.
        $overlap = $computation->allowances()
            ->where('allowance_type', $validated['allowance_type'])
            ->where('period_start', '<=', $validated['period_end'])
            ->where('period_end', '>=', $validated['period_start'])
            ->exists();

        if ($overlap) {
            return back()
                ->withErrors([
                    'period_start' =>
                        'An allowance of this type already covers part of the selected period.',
                ])
                ->withInput();
        }

        $validated['recorded_by'] = $request->user()->id;
        $validated['status'] = 'pending';

        $allowance = $computation->allowances()->create($validated);

        Log::info('Time allowance recorded for review', [
            'actor_id' => $request->user()->id,
            'computation_id' => $computation->id,
            'allowance_id' => $allowance->id,
        ]);

        return back()->with(
            'success',
            'Time allowance recorded for verification.'
        );
    }

    // Remove an erroneous pending entry
    public function removeAllowance(
        Request $request,
        GctaComputation $computation,
        TimeAllowance $allowance
    ) {
        $this->ensureEditable($computation);

        abort_unless(
            (int) $allowance->gcta_computation_id ===
            (int) $computation->id,
            404
        );

        abort_unless(
            $allowance->status === 'pending',
            403,
            'Only pending entries may be removed.'
        );

        Log::info('Pending allowance removed', [
            'actor_id' => $request->user()->id,
            'computation_id' => $computation->id,
            'allowance_id' => $allowance->id,
        ]);

        $allowance->delete();

        return back()->with(
            'success',
            'Pending allowance removed.'
        );
    }

    // Prevent access to archived PDL records
    private function ensureActivePdl(
        GctaComputation $computation
    ): void {
        abort_unless(
            $computation->pdl &&
            $computation->pdl->archived_at === null,
            404
        );
    }

    // Protect completed computation records
    private function ensureEditable(
        GctaComputation $computation
    ): void {
        $this->ensureActivePdl($computation);

        abort_unless(
            $computation->status === 'draft',
            403,
            'Only draft computations may be modified.'
        );
    }
}
