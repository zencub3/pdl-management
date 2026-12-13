<?php

use App\Models\DocumentGeneration;
use App\Models\Pdl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function recordsOfficerUser(): User
{
    $user = User::factory()->create();
    $user->forceFill(['role' => 'records', 'status' => 'approved'])->save();

    return $user;
}

function fictionalPdl(User $officer): Pdl
{
    return Pdl::create([
        'pdl_number' => 'TEST-' . Str::upper(Str::random(8)),
        'surname' => 'Sample',
        'first_name' => 'Jordan',
        'admission_date' => now()->toDateString(),
        'created_by' => $officer->id,
    ]);
}

test('records dashboard uses database counts and recent admissions', function () {
    $officer = recordsOfficerUser();
    fictionalPdl($officer);

    $this->actingAs($officer)
        ->get(route('cpj.dashboard'))
        ->assertOk()
        ->assertSee('Active registered PDL records:')
        ->assertSee('Jordan Sample')
        ->assertSee('Official Document Generator');
});

test('records officer can search document history and other roles cannot access it', function () {
    $officer = recordsOfficerUser();
    $pdl = fictionalPdl($officer);

    DocumentGeneration::create([
        'reference' => (string) Str::uuid(),
        'pdl_id' => $pdl->id,
        'document_type' => 'inmate-profile',
        'generated_by' => $officer->id,
        'verification_status' => 'draft',
        'template_version' => 'original-pdf-v1',
    ]);

    $this->actingAs($officer)
        ->get(route('cpj.documents.history', ['search' => 'Jordan']))
        ->assertOk()
        ->assertSee('Jordan Sample')
        ->assertSee('Draft');

    $paralegal = User::factory()->create();
    $paralegal->forceFill(['role' => 'paralegal', 'status' => 'approved'])->save();

    $this->actingAs($paralegal)
        ->get(route('cpj.documents.history'))
        ->assertForbidden();
});
