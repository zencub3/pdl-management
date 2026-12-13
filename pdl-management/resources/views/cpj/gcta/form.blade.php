@php

    $record = $computation ?? null;

    $selectedPdl = $pdl ?? $record?->pdl;

    $sections = [

        'Case Information' => [

            'case_number' => 'Criminal Case Number',
            'offense' => 'Charge / Offense',
            'court' => 'Committing Court',

        ],

        'Sentence Information' => [

            'sentence_start_date' => 'Sentence Start Date',
            'computation_date' => 'Computation Date',
            'sentence_years' => 'Sentence Years',
            'sentence_months' => 'Sentence Months',
            'sentence_days' => 'Sentence Days',

        ],

        'Verified Computation Information' => [

            'verified_time_served_days' => 'Verified Time Served (Days)',
            'verified_sentence_total_days' => 'Verified Sentence Duration (Days)',

        ],

        'Supporting Information' => [

            'supporting_reference' => 'Supporting Document Reference',
            'rules_reference' => 'Applicable Rules Reference',
            'remarks' => 'Remarks',

        ],

    ];

    $defaults = [

        'case_number' => $selectedPdl?->case_number,
        'offense' => $selectedPdl?->charge_offense,
        'court' => $selectedPdl?->committing_court,
        'computation_date' => now()->format('Y-m-d'),

    ];

    $dateFields = [
        'sentence_start_date',
        'computation_date',
    ];

    $numberFields = [
        'sentence_years',
        'sentence_months',
        'sentence_days',
        'verified_time_served_days',
        'verified_sentence_total_days',
    ];

    $textareaFields = [
        'offense',
        'supporting_reference',
        'remarks',
    ];

@endphp

@foreach($sections as $section => $fields)

    <fieldset style="margin-bottom:24px;padding:20px;border:1px solid #cbd5e1;border-radius:8px;">

        <legend>
            <strong>{{ $section }}</strong>
        </legend>

        @foreach($fields as $field => $label)

            @php

                $value = $record
                    ? $record->{$field}
                    : ($defaults[$field] ?? '');

                if ($value instanceof \DateTimeInterface) {
                    $value = $value->format('Y-m-d');
                }

            @endphp

            <div style="margin-bottom:16px;">

                <label for="{{ $field }}">
                    {{ $label }}
                </label>

                @if(in_array($field, $textareaFields))

                    <textarea
                        name="{{ $field }}"
                        id="{{ $field }}"
                        rows="3"
                    >{{ old($field, $value) }}</textarea>

                @elseif(in_array($field, $dateFields))

                    <input
                        type="date"
                        name="{{ $field }}"
                        id="{{ $field }}"
                        value="{{ old($field, $value) }}"
                        max="{{ now()->format('Y-m-d') }}"
                        @required($field === 'computation_date')
                    >

                @elseif(in_array($field, $numberFields))

                    <input
                        type="number"
                        name="{{ $field }}"
                        id="{{ $field }}"
                        value="{{ old($field, $value) }}"
                        min="0"
                        step="1"
                        @if($field === 'sentence_years') max="200" @endif
                        @if($field === 'sentence_months') max="11" @endif
                        @if($field === 'sentence_days') max="31" @endif
                    >

                @else

                    <input
                        type="text"
                        name="{{ $field }}"
                        id="{{ $field }}"
                        value="{{ old($field, $value) }}"
                    >

                @endif

                @error($field)

                    <small style="color:red;">
                        {{ $message }}
                    </small>

                @enderror

            </div>

        @endforeach

    </fieldset>

@endforeach

<p style="padding:12px;background:#fef3c7;border-radius:6px;">

    Enter only information supported by official records.
    Saving this computation does not establish release eligibility.

</p>
