<?php

namespace App\Http\Controllers;

use App\Models\Pdl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PdlController extends Controller
{
    // Display PDL Directory
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $pdls = Pdl::query()
            ->whereNull('archived_at')
            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('surname', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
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

                });

            })
            ->orderBy('surname')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('cpj.pdls.index', compact(
            'pdls',
            'search'
        ));
    }

    // Display PDL Registration Form
    public function create()
    {
        return view('cpj.pdls.create');
    }

    // Save New PDL Record
    public function store(Request $request)
    {
        $validated = $this->validatePdl($request);

        $validated['pdl_number'] =
            'PDL-' . now()->format('Y') . '-' .
            strtoupper((string) Str::ulid());

        $validated['created_by'] = $request->user()->id;

        $pdl = Pdl::create($validated);

        Log::info('PDL record created', [
            'actor_id' => $request->user()->id,
            'record_id' => $pdl->id,
        ]);

        return redirect()
            ->route('cpj.pdls.show', $pdl)
            ->with(
                'success',
                'PDL registered successfully.'
            );
    }

    // Display Individual PDL Profile
    public function show(Pdl $pdl)
    {
        abort_if($pdl->archived_at !== null, 404);

        $pdl->load('creator');

        return view('cpj.pdls.show', compact('pdl'));
    }

    // Display Edit PDL Form
    public function edit(Pdl $pdl)
    {
        abort_if($pdl->archived_at !== null, 404);

        return view('cpj.pdls.edit', compact('pdl'));
    }

    // Update Existing PDL Record
    public function update(Request $request, Pdl $pdl)
    {
        abort_if($pdl->archived_at !== null, 404);

        $validated = $this->validatePdl($request);

        $pdl->update($validated);

        Log::info('PDL record updated', [
            'actor_id' => $request->user()->id,
            'record_id' => $pdl->id,
        ]);

        return redirect()
            ->route('cpj.pdls.show', $pdl)
            ->with(
                'success',
                'PDL information updated successfully.'
            );
    }

    // Archive PDL Record
    public function archive(Request $request, Pdl $pdl)
    {
        abort_if($pdl->archived_at !== null, 409);

        $pdl->update([
            'archived_at' => now(),
        ]);

        Log::info('PDL record archived', [
            'actor_id' => $request->user()->id,
            'record_id' => $pdl->id,
        ]);

        return redirect()
            ->route('cpj.pdls.index')
            ->with(
                'success',
                'PDL record archived successfully.'
            );
    }

    // Validate PDL Information
    private function validatePdl(Request $request): array
    {
        return $request->validate([

            // Admission Information

            'admission_date' => 'required|date|before_or_equal:today',
            'committing_court' => 'nullable|string|max:255',
            'case_number' => 'nullable|string|max:255',

            // Personal Data Information

            'surname' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'extension_name' => 'nullable|string|max:30',

            'birth_date' => 'nullable|date|before_or_equal:admission_date',
            'birthplace' => 'nullable|string|max:255',

            'sex' => [
                'nullable',
                Rule::in([
                    'Male',
                    'Female',
                ]),
            ],

            'civil_status' => [
                'nullable',
                Rule::in([
                    'Single',
                    'Married',
                    'Widowed',
                    'Separated',
                    'Annulled',
                ]),
            ],

            'number_of_children' => 'nullable|integer|min:0|max:100',

            // Family Information

            'spouse_name' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_maiden_name' => 'nullable|string|max:255',

            // Background Information

            'permanent_address' => 'nullable|string|max:2000',
            'religion' => 'nullable|string|max:255',
            'citizenship' => 'nullable|string|max:255',
            'educational_attainment' => 'nullable|string|max:255',
            'occupation' => 'nullable|string|max:255',
            'skills' => 'nullable|string|max:2000',

            // First Emergency Contact

            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:255',
            'emergency_contact_address' => 'nullable|string|max:2000',
            'emergency_contact_number' => 'nullable|string|max:30',

            // Second Emergency Contact

            'emergency_contact_name_2' => 'nullable|string|max:255',
            'emergency_contact_relationship_2' => 'nullable|string|max:255',
            'emergency_contact_address_2' => 'nullable|string|max:2000',
            'emergency_contact_number_2' => 'nullable|string|max:30',

            // Identification and Medical Information

            'distinguishing_features' => 'nullable|string|max:2000',
            'medical_information' => 'nullable|string|max:2000',

            // Criminal Records and Arrest Information

            'charge_offense' => 'nullable|string|max:2000',
            'place_of_arrest' => 'nullable|string|max:255',
            'committing_officer' => 'nullable|string|max:255',
            'arrest_circumstances' => 'nullable|string|max:2000',
            'arrest_datetime' => 'nullable|date|before_or_equal:now',
            'previous_record' => 'nullable|string|max:2000',
            'other_pending_case' => 'nullable|string|max:2000',

            // Officer Information
            'receiving_officer' => 'nullable|string|max:255',
            'interviewing_officer' => 'nullable|string|max:255',
            'reviewing_officer' => 'nullable|string|max:255',
            'provincial_warden' => 'nullable|string|max:255',

            // Additional Document Information
            'commitment_date' => 'nullable|date|before_or_equal:today',
            'impression_date' => 'nullable|date|before_or_equal:today',
            'manifesto_signed_date' => 'nullable|date|before_or_equal:today',

            'counsel_name' => 'nullable|string|max:255',
            'counsel_roll_number' => 'nullable|string|max:100',
            'counsel_ibp_number' => 'nullable|string|max:100',
            'counsel_certification_date' => 'nullable|date|before_or_equal:today',

            'administrative_officer' => 'nullable|string|max:255',

        ]);
    }
}
