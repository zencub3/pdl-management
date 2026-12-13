@extends('cpj.layout')

@section('title', 'CPJ Excel Computation Comparison')

@section('content')

<div class="card">

    <h2>CPJ Excel Computation Comparison</h2>

    <a href="{{ route('cpj.gcta.index') }}">
        Back to GCTA Computations
    </a>

    <p>
        Automatically calculate elapsed duration and compare
        the original CPJ Computation worksheet formulas.
    </p>

    <p style="background:#fef3c7;padding:15px;border-radius:6px;">

        Prototype validation only. This feature does not
        grant allowances, modify verified PDL records
        or authorize release.

    </p>

    @if($errors->any())

        <div style="background:#fee2e2;color:#b91c1c;padding:15px;border-radius:6px;margin:20px 0;">

            <strong>Unable to complete computation:</strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST"
          action="{{ route('cpj.gcta.excel-comparison.calculate') }}">

        @csrf

        <fieldset style="margin:20px 0;padding:20px;border:1px solid #cbd5e1;border-radius:8px;">

            <legend>
                <strong>Computation Dates</strong>
            </legend>

            <label for="commitment_date">
                Commitment Date
            </label>

            <input
                type="date"
                name="commitment_date"
                id="commitment_date"
                value="{{ old('commitment_date', $values['commitment_date'] ?? '') }}"
                max="{{ now('Asia/Manila')->format('Y-m-d') }}"
                required
            >

            <label for="computation_date">
                Computation Date
            </label>

            <input
                type="date"
                name="computation_date"
                id="computation_date"
                value="{{ old('computation_date', $values['computation_date'] ?? now('Asia/Manila')->format('Y-m-d')) }}"
                max="{{ now('Asia/Manila')->format('Y-m-d') }}"
                required
            >

        </fieldset>

        <fieldset style="margin:20px 0;padding:20px;border:1px solid #cbd5e1;border-radius:8px;">

            <legend>
                <strong>TASTAM Information</strong>
            </legend>

            <label for="tastm_months">
                Entered TASTAM Months
            </label>

            <input
                type="number"
                name="tastm_months"
                id="tastm_months"
                value="{{ old('tastm_months', $values['tastm_months'] ?? 0) }}"
                min="0"
                max="2400"
                step="1"
                required
            >

            <h4>Manual TASTAM Duration</h4>

            <p>
                Corresponds to cells C22, D22 and E22
                in the original Excel worksheet.
            </p>

            @php

                $tastmFields = [

                    'tastm_years' => ['Years', 200],

                    'tastm_remaining_months' => ['Months', 12],

                    'tastm_remaining_days' => ['Days', 31],

                ];

            @endphp

            @foreach($tastmFields as $name => $settings)

                <label for="{{ $name }}">
                    {{ $settings[0] }}
                </label>

                <input
                    type="number"
                    name="{{ $name }}"
                    id="{{ $name }}"
                    value="{{ old($name, $values[$name] ?? 0) }}"
                    min="0"
                    max="{{ $settings[1] }}"
                    step="1"
                    required
                >

            @endforeach

        </fieldset>

        <button type="submit">
            Calculate Excel Comparison
        </button>

        <a class="button"
           href="{{ route('cpj.gcta.excel-comparison') }}">
            Reset
        </a>

    </form>

    @if($result !== null)

        <h3>Automatically Calculated Duration</h3>

        <table>

            <tr>

                <th>Commitment Date</th>

                <td>
                    {{ $result['duration']['commitment_date'] }}
                </td>

            </tr>

            <tr>

                <th>Computation Date</th>

                <td>
                    {{ $result['duration']['computation_date'] }}
                </td>

            </tr>

            <tr>

                <th>Completed Years</th>

                <td>
                    {{ $result['duration']['years'] }}
                </td>

            </tr>

            <tr>

                <th>Remaining Months</th>

                <td>
                    {{ $result['duration']['months'] }}
                </td>

            </tr>

            <tr>

                <th>Remaining Days</th>

                <td>
                    {{ $result['duration']['days'] }}
                </td>

            </tr>

            <tr>

                <th>Total Completed Months</th>

                <td>
                    {{ $result['total_months'] }}
                </td>

            </tr>

        </table>

        <h3>Excel Formula Results</h3>

        <table>

            <tr>

                <th>Applied Excel GCTA Rate</th>

                <td>
                    {{ $result['gcta_rate'] }}
                </td>

            </tr>

            <tr>

                <th>Total Calculated GCTA Days</th>

                <td>
                    {{ $result['gcta_days'] }}
                </td>

            </tr>

            <tr>

                <th>TASTAM Rate</th>

                <td>
                    {{ $result['tastm_rate'] }}
                </td>

            </tr>

            <tr>

                <th>Entered TASTAM Months</th>

                <td>
                    {{ $result['tastm_months'] }}
                </td>

            </tr>

            <tr>

                <th>Calculated TASTAM Days</th>

                <td>
                    {{ $result['tastm_days'] }}
                </td>

            </tr>

        </table>

        <h3>Duration Breakdown</h3>

        <div style="overflow-x:auto;">

            <table>

                <thead>

                    <tr>

                        <th>Description</th>

                        <th>Years</th>

                        <th>Months</th>

                        <th>Days</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach([

                        'cpi' => 'Excel CPI Duration',

                        'gcta' => 'Excel GCTA Duration',

                        'cpi_gcta' => 'CPI + GCTA',

                        'converted_tastm' => 'Calculated TASTAM Conversion',

                        'manual_tastm' => 'Manual TASTAM Duration',

                        'combined' => 'Excel CPI + GCTA + TASTAM',

                    ] as $key => $label)

                        <tr>

                            <td>
                                {{ $label }}
                            </td>

                            <td>
                                {{ $result[$key]['years'] }}
                            </td>

                            <td>
                                {{ $result[$key]['months'] }}
                            </td>

                            <td>
                                {{ $result[$key]['days'] }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        @if(count($result['warnings']) > 0)

            <div style="background:#fef3c7;padding:15px;margin-top:20px;border-radius:6px;">

                <strong>Detected Discrepancies</strong>

                <ul>

                    @foreach($result['warnings'] as $warning)

                        <li>{{ $warning }}</li>

                    @endforeach

                </ul>

            </div>

        @else

            <div style="background:#f1f5f9;padding:15px;margin-top:20px;border-radius:6px;">

                No discrepancies detected by the
                currently implemented comparison checks.

            </div>

        @endif

        <h3>Computation Reference</h3>

        <p>

            <strong>Source:</strong>

            {{ $result['source'] }}

        </p>

        <p>

            <strong>Method:</strong>

            {{ $result['method'] }}

        </p>

        <p>

            <strong>Status:</strong>

            Excel Comparison Only

        </p>

        <p style="font-size:13px;color:#64748b;">

            Elapsed duration is not automatically equivalent
            to legally approved preventive imprisonment credit.
            Results require independent verification.

        </p>

    @endif

</div>

@endsection
