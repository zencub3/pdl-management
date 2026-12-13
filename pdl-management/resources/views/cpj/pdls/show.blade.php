@extends('cpj.layout')

@section('title', 'PDL Profile')

@section('content')

<nav>

    <a href="{{ route('cpj.dashboard') }}">
        Dashboard
    </a>

    <a href="{{ route('cpj.pdls.index') }}">
        PDL Directory
    </a>

    <a class="button"
       href="{{ route('cpj.pdls.edit', $pdl) }}">
        Edit Information
    </a>

</nav>

<div class="card">

    <h2>{{ $pdl->full_name }}</h2>

    <p>
        <strong>PDL Number:</strong>
        {{ $pdl->pdl_number }}
    </p>

    <p>
        <strong>Age:</strong>
        {{ $pdl->age ?? 'Not recorded' }}
    </p>

    @php

        $sections = [

            'Admission Information' => [
                'admission_date' => 'Admission Date',
                'committing_court' => 'Committing Court',
                'case_number' => 'Case Number',
            ],

            'Personal Information' => [
                'surname' => 'Surname',
                'first_name' => 'First Name',
                'middle_name' => 'Middle Name',
                'nickname' => 'Nickname',
                'extension_name' => 'Extension Name',
                'birth_date' => 'Birth Date',
                'birthplace' => 'Birthplace',
                'sex' => 'Sex',
                'civil_status' => 'Civil Status',
                'number_of_children' => 'Number of Children',
            ],

            'Family Information' => [
                'spouse_name' => 'Spouse Name',
                'father_name' => "Father's Name",
                'mother_maiden_name' => "Mother's Maiden Name",
            ],

            'Background Information' => [
                'permanent_address' => 'Permanent Address',
                'religion' => 'Religion',
                'citizenship' => 'Citizenship',
                'educational_attainment' => 'Education',
                'occupation' => 'Occupation',
                'skills' => 'Skills',
            ],

            'Emergency Contact' => [
                'emergency_contact_name' => 'Name',
                'emergency_contact_relationship' => 'Relationship',
                'emergency_contact_address' => 'Address',
                'emergency_contact_number' => 'Contact Number',
            ],

            'Second Emergency Contact' => [
                'emergency_contact_name_2' => 'Name',
                'emergency_contact_relationship_2' => 'Relationship',
                'emergency_contact_address_2' => 'Address',
                'emergency_contact_number_2' => 'Contact Number',
            ],

            'Identification and Medical Information' => [
                'distinguishing_features' => 'Distinguishing Features',
                'medical_information' => 'Medical Information',
            ],

            'Criminal Records' => [
                'charge_offense' => 'Charge / Offense',
                'place_of_arrest' => 'Place of Arrest',
                'committing_officer' => 'Committing Officer',
                'arrest_circumstances' => 'Circumstances Surrounding Arrest',
                'arrest_datetime' => 'Date and Time of Arrest',
                'previous_record' => 'Previous Record',
                'other_pending_case' => 'Other Pending Case',
            ],

            'Officer Information' => [
                'receiving_officer' => 'Receiving Officer',
                'interviewing_officer' => 'Prepared / Interviewed by',
                'reviewing_officer' => 'Verified / Reviewed by',
                'provincial_warden' => 'Provincial Warden',
            ],

            'Prisoner Impression Information' => [
                'impression_date' => 'Date Impression Taken',
            ],

            'Legal Counsel Information' => [
                'counsel_name' => 'Name of Counsel',
                'counsel_roll_number' => 'Roll Number',
                'counsel_ibp_number' => 'IBP Number',
                'counsel_certification_date' => 'Certification Date',
            ],

            'Additional Document Information' => [
                'commitment_date' => 'Commitment Date',
                'manifesto_signed_date' => 'Manifesto Signed Date',
                'administrative_officer' => 'Administrative Officer II',
            ],

        ];

    @endphp

    @foreach($sections as $title => $fields)

        <h3>{{ $title }}</h3>

        <table>

            @foreach($fields as $field => $label)

                @php

                    $value = $pdl->{$field};

                    if ($value instanceof \DateTimeInterface) {

                        $value = $value->format(
                            $field === 'arrest_datetime'
                                ? 'F d, Y h:i A'
                                : 'F d, Y'
                        );

                    }

                @endphp

                <tr>

                    <th style="width:35%;">
                        {{ $label }}
                    </th>

                    <td>
                        {{ $value ?? 'Not recorded' }}
                    </td>

                </tr>

            @endforeach

        </table>

    @endforeach

    <h3>Record Information</h3>

    <p>
        Interviewed / Registered by:
        {{ $pdl->creator?->name ?? 'Not recorded' }}
    </p>

    <p>
        Created:
        {{ $pdl->created_at?->format('M d, Y h:i A') ?? 'Not recorded' }}
    </p>

    <hr>

    <form method="POST"
          action="{{ route('cpj.pdls.archive', $pdl) }}"
          onsubmit="return confirm('Archive this record? This does not authorize release or delete the record.')">

        @csrf
        @method('PATCH')

        <button type="submit" class="danger">
            Archive Record
        </button>

    </form>

</div>

@endsection
