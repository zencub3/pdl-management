@extends('cpj.layout')

@section('title', 'GCTA Estimation')

@section('content')

<div class="card">

    <h2>GCTA Computation Estimator</h2>

    <a href="{{ route('cpj.gcta.show', $computation) }}">
        Back to Computation Details
    </a>

    <div style="background:#f1f5f9;padding:20px;margin:20px 0;border-radius:8px;">

        <p>
            <strong>PDL:</strong>
            {{ $computation->pdl->full_name }}
        </p>

        <p>
            <strong>Reference:</strong>
            {{ $computation->reference_number }}
        </p>

        <p>
            <strong>Computation Date:</strong>
            {{ $computation->computation_date->format('F d, Y') }}
        </p>

    </div>

    @if($errors->any())

        <ul style="color:#b91c1c;">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    @endif

    <h3>Reference GCTA Rates</h3>

    <table>

        <thead>

            <tr>
                <th>Year of Imprisonment</th>
                <th>Days per Qualifying Month</th>
            </tr>

        </thead>

        <tbody>

            <tr><td>1st - 2nd Year</td><td>20</td></tr>
            <tr><td>3rd - 5th Year</td><td>23</td></tr>
            <tr><td>6th - 10th Year</td><td>25</td></tr>
            <tr><td>11th Year Onwards</td><td>30</td></tr>

        </tbody>

    </table>

    <h3>Qualifying Periods</h3>

    <p>
        Enter only qualifying months supported by
        documented good conduct records.
    </p>

    <form method="POST"
          action="{{ route('cpj.gcta.estimate.calculate', $computation) }}">

        @csrf

        <div style="overflow-x:auto;">

            <table>

                <thead>

                    <tr>
                        <th>Imprisonment Year</th>
                        <th>Qualifying Months</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody id="period-rows">

                    @foreach(old('periods', $periods ?: [['imprisonment_year' => 1, 'qualifying_months' => 0]]) as $index => $period)

                        <tr>

                            <td>

                                <input
                                    type="number"
                                    name="periods[{{ $index }}][imprisonment_year]"
                                    value="{{ $period['imprisonment_year'] }}"
                                    min="1"
                                    max="200"
                                    required
                                >

                            </td>

                            <td>

                                <input
                                    type="number"
                                    name="periods[{{ $index }}][qualifying_months]"
                                    value="{{ $period['qualifying_months'] }}"
                                    min="0"
                                    max="12"
                                    required
                                >

                            </td>

                            <td>

                                <button
                                    type="button"
                                    onclick="removePeriod(this)"
                                >
                                    Remove
                                </button>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <button type="button" onclick="addPeriod()">
            Add Imprisonment Year
        </button>

        <p>

            <label>

                <input
                    type="checkbox"
                    name="confirm_periods"
                    value="1"
                    style="width:auto;"
                    required
                >

                I confirm that the entered qualifying
                periods are based on supporting records.

            </label>

        </p>

        <button type="submit">
            Calculate Estimated GCTA
        </button>

    </form>

    @if($estimate !== null)

        <h3>Estimated Computation Breakdown</h3>

        <table>

            <thead>

                <tr>
                    <th>Year</th>
                    <th>Qualifying Months</th>
                    <th>Monthly Rate</th>
                    <th>Estimated Days</th>
                </tr>

            </thead>

            <tbody>

                @foreach($estimate['breakdown'] as $row)

                    <tr>

                        <td>{{ $row['imprisonment_year'] }}</td>

                        <td>{{ $row['qualifying_months'] }}</td>

                        <td>{{ $row['monthly_rate'] }}</td>

                        <td>{{ $row['estimated_days'] }}</td>

                    </tr>

                @endforeach

            </tbody>

        </table>

        <div style="background:#f1f5f9;padding:20px;margin-top:20px;border-radius:8px;">

            <p>
                <strong>Total Qualifying Months:</strong>
                {{ $estimate['total_qualifying_months'] }}
            </p>

            <p>
                <strong>Estimated GCTA Days:</strong>
                {{ $estimate['estimated_gcta_days'] }}
            </p>

            <p>
                <strong>Independently Verified GCTA Days:</strong>
                {{ $computation->recorded_gcta }}
            </p>

            <p>
                <strong>Rules Reference:</strong>
                {{ $estimate['rules_reference'] }}
            </p>

            <p>
                <strong>Status:</strong>
                Estimate Only
            </p>

        </div>

    @endif

    <p style="background:#fef3c7;padding:15px;border-radius:6px;">

        This estimator does not determine legal eligibility,
        grant time allowances, modify verified records or
        authorize release. All results require independent
        review and supporting documentation.

    </p>

</div>

<script>

    const periodRows =
        document.getElementById('period-rows');

    let nextIndex = Math.max(
        0,
        ...Array.from(
            periodRows.querySelectorAll('input[name]')
        ).map(input => {
            const match = input.name.match(/\[(\d+)\]/);
            return match ? Number(match[1]) + 1 : 0;
        })
    );

    function addPeriod() {

        if (periodRows.rows.length >= 200) {
            return;
        }

        const row = document.createElement('tr');

        row.innerHTML = `

            <td>
                <input
                    type="number"
                    name="periods[${nextIndex}][imprisonment_year]"
                    min="1"
                    max="200"
                    required
                >
            </td>

            <td>
                <input
                    type="number"
                    name="periods[${nextIndex}][qualifying_months]"
                    value="0"
                    min="0"
                    max="12"
                    required
                >
            </td>

            <td>
                <button
                    type="button"
                    onclick="removePeriod(this)"
                >
                    Remove
                </button>
            </td>

        `;

        periodRows.appendChild(row);

        nextIndex++;

    }

    function removePeriod(button) {

        if (periodRows.rows.length <= 1) {

            alert('At least one period is required.');

            return;

        }

        button.closest('tr').remove();

    }

</script>

@endsection
