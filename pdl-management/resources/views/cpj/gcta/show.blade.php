@extends('cpj.layout')

@section('title', 'GCTA Computation Details')

@section('content')

<div class="card">

    <h2>GCTA Computation Details</h2>

    <div style="display:flex;gap:15px;flex-wrap:wrap;">

        <a href="{{ route('cpj.gcta.index') }}">
            Back to Computations
        </a>

        @if($computation->status === 'draft')

            <a href="{{ route('cpj.gcta.edit', $computation) }}">
                Edit Computation
            </a>

        @endif

    </div>

    @if(session('success'))

        <p style="color:green;">
            {{ session('success') }}
        </p>

    @endif

    @if($errors->any())

        <ul style="color:red;">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    @endif

    <h3>PDL Information</h3>

    <table>

        <tr>
            <th>Name</th>
            <td>{{ $computation->pdl->full_name }}</td>
        </tr>

        <tr>
            <th>PDL Number</th>
            <td>{{ $computation->pdl->pdl_number }}</td>
        </tr>

        <tr>
            <th>Reference Number</th>
            <td>{{ $computation->reference_number }}</td>
        </tr>

        <tr>
            <th>Case Number</th>
            <td>{{ $computation->case_number ?? 'Not recorded' }}</td>
        </tr>

        <tr>
            <th>Charge / Offense</th>
            <td>{{ $computation->offense ?? 'Not recorded' }}</td>
        </tr>

        <tr>
            <th>Committing Court</th>
            <td>{{ $computation->court ?? 'Not recorded' }}</td>
        </tr>

        <tr>
            <th>Admission Date</th>
            <td>{{ $computation->admission_date?->format('F d, Y') ?? 'Not recorded' }}</td>
        </tr>

        <tr>
            <th>Commitment Date</th>
            <td>{{ $computation->commitment_date?->format('F d, Y') ?? 'Not recorded' }}</td>
        </tr>

        <tr>
            <th>Sentence Start Date</th>
            <td>{{ $computation->sentence_start_date?->format('F d, Y') ?? 'Not recorded' }}</td>
        </tr>

        <tr>
            <th>Computation Date</th>
            <td>{{ $computation->computation_date->format('F d, Y') }}</td>
        </tr>

        <tr>
            <th>Recorded Sentence</th>
            <td>{{ $computation->sentence_description }}</td>
        </tr>

        <tr>
            <th>Prepared By</th>
            <td>{{ $computation->preparer?->name ?? 'Unknown' }}</td>
        </tr>

        <tr>
            <th>Status</th>
            <td>{{ ucfirst($computation->status) }}</td>
        </tr>

        <tr>
            <th>Reviewed By</th>
            <td>{{ $computation->reviewer?->name ?? 'Not yet reviewed' }}</td>
        </tr>

        <tr>
            <th>Reviewed At</th>
            <td>{{ $computation->reviewed_at?->format('M d, Y h:i A') ?? '—' }}</td>
        </tr>

    </table>

    <h3>Time Allowance Records</h3>

    <div style="overflow-x:auto;">

        <table>

            <thead>

                <tr>
                    <th>Type</th>
                    <th>Period Start</th>
                    <th>Period End</th>
                    <th>Recorded Days</th>
                    <th>Reference</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($computation->allowances as $allowance)

                    <tr>

                        <td>{{ $allowance->allowance_type }}</td>

                        <td>{{ $allowance->period_start?->format('M d, Y') }}</td>

                        <td>{{ $allowance->period_end?->format('M d, Y') }}</td>

                        <td>{{ $allowance->credited_days }}</td>

                        <td>{{ $allowance->reference_number }}</td>

                        <td>{{ ucfirst($allowance->status) }}</td>

                        <td>

                            @if($allowance->status === 'pending' && $computation->status === 'draft')

                                <form
                                    method="POST"
                                    action="{{ route('cpj.gcta.allowances.destroy', [$computation, $allowance]) }}"
                                    onsubmit="return confirm('Remove this pending allowance?');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">
                                        Remove
                                    </button>

                                </form>

                            @else

                                —

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7">
                            No time allowance records yet.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if($computation->status === 'draft')

        <h3>Record Time Allowance</h3>

        <form method="POST" action="{{ route('cpj.gcta.allowances.store', $computation) }}">

            @csrf

            <label for="allowance_type">
                Allowance Type
            </label>

            <select id="allowance_type" name="allowance_type" required>

                <option value="">Select Allowance</option>

                <option value="CPI" @selected(old('allowance_type') === 'CPI')>
                    Credit for Preventive Imprisonment
                </option>

                <option value="GCTA" @selected(old('allowance_type') === 'GCTA')>
                    Good Conduct Time Allowance
                </option>

                <option value="TASTM" @selected(old('allowance_type') === 'TASTM')>
                    Time Allowance for Study, Teaching and Mentoring
                </option>

            </select>

            <label for="period_start">
                Period Start
            </label>

            <input
                type="date"
                id="period_start"
                name="period_start"
                value="{{ old('period_start') }}"
                max="{{ $computation->computation_date->format('Y-m-d') }}"
                required
            >

            <label for="period_end">
                Period End
            </label>

            <input
                type="date"
                id="period_end"
                name="period_end"
                value="{{ old('period_end') }}"
                max="{{ $computation->computation_date->format('Y-m-d') }}"
                required
            >

            <label for="credited_days">
                Documented Credited Days
            </label>

            <input
                type="number"
                id="credited_days"
                name="credited_days"
                value="{{ old('credited_days') }}"
                min="1"
                max="100000"
                required
            >

            <label for="reference_number">
                Supporting Reference Number
            </label>

            <input
                type="text"
                id="reference_number"
                name="reference_number"
                value="{{ old('reference_number') }}"
                required
            >

            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                rows="3"
            >{{ old('description') }}</textarea>

            <label for="remarks">
                Remarks
            </label>

            <textarea
                id="remarks"
                name="remarks"
                rows="3"
            >{{ old('remarks') }}</textarea>

            <button type="submit">
                Save Time Allowance
            </button>

        </form>

    @endif

    <h3>Computation Summary</h3>

    <table>

        <tr>
            <th>Recorded Sentence Duration</th>
            <td>{{ $computation->verified_sentence_total_days ?? 'Not recorded' }}</td>
        </tr>

        <tr>
            <th>Recorded Time Served</th>
            <td>{{ $computation->verified_time_served_days ?? 'Not recorded' }}</td>
        </tr>

        <tr>
            <th>Verified CPI Days</th>
            <td>{{ $computation->recorded_cpi }}</td>
        </tr>

        <tr>
            <th>Verified GCTA Days</th>
            <td>{{ $computation->recorded_gcta }}</td>
        </tr>

        <tr>
            <th>Verified TASTM Days</th>
            <td>{{ $computation->recorded_tastm }}</td>
        </tr>

        <tr>
            <th>Pending Allowance Entries</th>
            <td>{{ $computation->pending_allowances }}</td>
        </tr>

    </table>
        @if($computation->status === 'draft')

        <div style="margin:20px 0;">

            <a class="button"
            href="{{ route('cpj.gcta.estimate', $computation) }}">

                Open GCTA Computation Estimator

            </a>

        </div>

    @endif
    @include('cpj.gcta.decision-support')
    
    @include('cpj.gcta.verification')
    <h3>Supporting Information</h3>

    <p>
        <strong>Supporting Reference:</strong>
        {{ $computation->supporting_reference ?? 'Not recorded' }}
    </p>

    <p>
        <strong>Rules Reference:</strong>
        {{ $computation->rules_reference ?? 'Not recorded' }}
    </p>

    <p>
        <strong>Remarks:</strong>
        {{ $computation->remarks ?? 'None' }}
    </p>

    <p style="background:#fef3c7;padding:15px;border-radius:6px;">

        This computation is for records preparation and review.
        It does not constitute an official release determination.

    </p>

</div>

@endsection
