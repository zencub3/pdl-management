@php

    $record = $pdl ?? null;

    $sections = [

        'Admission Information' => [
            'admission_date' => 'Admission Date',
            'committing_court' => 'Committing Court',
            'case_number' => 'Case Number',
        ],

        'Personal Data Information' => [
            'surname' => 'Surname',
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name',
            'nickname' => 'Nickname',
            'extension_name' => 'Extension Name',
            'civil_status' => 'Civil Status',
            'sex' => 'Sex',
            'birth_date' => 'Birthday',
            'number_of_children' => 'Number of Children',
            'birthplace' => 'Birthplace',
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
            'educational_attainment' => 'Highest Educational Attainment',
            'occupation' => 'Occupation',
            'skills' => 'Skills',
        ],

        'Contact Person In Case of Emergency' => [
            'emergency_contact_name' => 'Name',
            'emergency_contact_relationship' => 'Relationship',
            'emergency_contact_address' => 'Address',
            'emergency_contact_number' => 'Contact Number',
        ],

        'Second Emergency Contact (Optional)' => [
            'emergency_contact_name_2' => 'Name',
            'emergency_contact_relationship_2' => 'Relationship',
            'emergency_contact_address_2' => 'Address',
            'emergency_contact_number_2' => 'Contact Number',
        ],

        'Identification and Medical Information' => [
            'distinguishing_features' => 'Prominent Distinguishing Facial Features',
            'medical_information' => 'Complain Illness / Medical Record',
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
            'interviewing_officer' => 'Prepared / Interviewed by (Asst. Paralegal)',
            'reviewing_officer' => 'Verified / Reviewed by (Records Officer)',
            'provincial_warden' => 'Certified Correct (Provincial Warden)',
        ],

        ];

        $dateFields = [
            'birth_date',
            'admission_date',
            'commitment_date',
            'impression_date',
            'manifesto_signed_date',
            'counsel_certification_date',
        ];

        $requiredFields = [
            'surname',
            'first_name',
            'admission_date',
        ];

        $textareas = [
            'permanent_address',
            'skills',
            'emergency_contact_address',
            'emergency_contact_address_2',
            'distinguishing_features',
            'medical_information',
            'charge_offense',
            'arrest_circumstances',
            'previous_record',
            'other_pending_case',
        ];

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

    

@endphp

<style>

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    fieldset {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 24px;
    }

    legend {
        font-weight: bold;
        padding: 0 10px;
    }

    textarea {
        width: 100%;
        min-height: 85px;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font: inherit;
    }

    .field-error {
        color: #b91c1c;
        font-size: 13px;
    }

    @media (max-width: 700px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

</style>

@foreach($sections as $section => $fields)

    <fieldset>

        <legend>{{ $section }}</legend>

        <div class="form-grid">

            @foreach($fields as $name => $label)

                @php

                    $value = $record?->{$name};

                    if ($value instanceof \DateTimeInterface) {

                        $value = $name === 'arrest_datetime'
                            ? $value->format('Y-m-d\TH:i')
                            : $value->format('Y-m-d');

                    }

                    $value = old($name, $value);

                @endphp

                <div>

                    <label for="{{ $name }}">

                        {{ $label }}

                        @if(in_array($name, $requiredFields))
                            *
                        @endif

                    </label>

                    @if($name === 'sex')

                        <select name="{{ $name }}" id="{{ $name }}">

                            <option value="">Select sex</option>

                            @foreach(['Male', 'Female'] as $option)

                                <option value="{{ $option }}"
                                    @selected($value === $option)>

                                    {{ $option }}

                                </option>

                            @endforeach

                        </select>

                    @elseif($name === 'civil_status')

                        <select name="{{ $name }}" id="{{ $name }}">

                            <option value="">Select civil status</option>

                            @foreach([
                                'Single',
                                'Married',
                                'Widowed',
                                'Separated',
                                'Annulled'
                            ] as $option)

                                <option value="{{ $option }}"
                                    @selected($value === $option)>

                                    {{ $option }}

                                </option>

                            @endforeach

                        </select>

                    @elseif(in_array($name, $textareas))

                        <textarea
                            name="{{ $name }}"
                            id="{{ $name }}"
                        >{{ $value }}</textarea>

                    @elseif($name === 'arrest_datetime')

                        <input
                            type="datetime-local"
                            name="{{ $name }}"
                            id="{{ $name }}"
                            value="{{ $value }}"
                        >

                    @else

                        <input

                            type="{{ in_array($name, $dateFields)
                                ? 'date'
                                : ($name === 'number_of_children'
                                    ? 'number'
                                    : 'text') }}"

                            name="{{ $name }}"
                            id="{{ $name }}"
                            value="{{ $value }}"

                            @if(in_array($name, $requiredFields))
                                required
                            @endif

                            @if($name === 'number_of_children')
                                min="0"
                                max="100"
                            @endif

                            @if(in_array($name, $dateFields))
                                max="{{ now()->toDateString() }}"
                            @endif

                        >

                    @endif

                    @error($name)

                        <p class="field-error">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            @endforeach

        </div>

    </fieldset>

@endforeach
