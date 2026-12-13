<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pdl extends Model
{
    protected $table = 'pdls';

    protected $fillable = [
        'pdl_number',

        // Personal Information
        'surname',
        'first_name',
        'middle_name',
        'nickname',
        'extension_name',
        'birth_date',
        'birthplace',
        'sex',
        'civil_status',

        // Family Information
        'number_of_children',
        'spouse_name',
        'father_name',
        'mother_maiden_name',

        // Background Information
        'permanent_address',
        'religion',
        'citizenship',
        'educational_attainment',
        'occupation',
        'skills',

        // Emergency Contact
        'emergency_contact_name',
        'emergency_contact_relationship',
        'emergency_contact_address',
        'emergency_contact_number',

        // Second Emergency Contact
        'emergency_contact_name_2',
        'emergency_contact_relationship_2',
        'emergency_contact_address_2',
        'emergency_contact_number_2',

        // Identification and Medical
        'distinguishing_features',
        'medical_information',

        // Admission Information
        'admission_date',
        'committing_court',
        'case_number',

        // Criminal Records
        'charge_offense',
        'place_of_arrest',
        'committing_officer',
        'arrest_circumstances',
        'arrest_datetime',
        'previous_record',
        'other_pending_case',

        // Officer Information
        'receiving_officer',
        'interviewing_officer',
        'reviewing_officer',
        'provincial_warden',

        // Administrative Information
        'created_by',
        'archived_at',

        // Additional Document Information
        'commitment_date',
        'impression_date',
        'manifesto_signed_date',
        'counsel_name',
        'counsel_roll_number',
        'counsel_ibp_number',
        'counsel_certification_date',
        'administrative_officer',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'admission_date' => 'date',
        'arrest_datetime' => 'datetime',
        'archived_at' => 'datetime',
        'commitment_date' => 'date',
        'impression_date' => 'date',
        'manifesto_signed_date' => 'date',
        'counsel_certification_date' => 'date',
    ];

    // Automatically Generate Full Name
    public function getFullNameAttribute(): string
    {
        return implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->surname,
            $this->extension_name,
        ]));
    }

    // Automatically Calculate Age
    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    // Officer Who Created the Record
    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    // GCTA Computation History
    public function gctaComputations()
    {
        return $this->hasMany(GctaComputation::class);
    }

    // Latest GCTA Computation
    public function latestGctaComputation()
    {
        return $this->hasOne(GctaComputation::class)
            ->ofMany([
                'computation_date' => 'max',
                'id' => 'max',
            ]);
    }
}
