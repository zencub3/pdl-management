@extends('cpj.layout')

@section('title', 'GCTA Computations')

@section('content')

<div class="card">

    <h2>GCTA Computation Assistance</h2>

    <p>Manage computation records and documented time allowances.</p>

    @if(session('success'))
        <p style="color:green;">
            {{ session('success') }}
        </p>
    @endif

    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;">

        <a class="button" href="{{ route('cpj.dashboard') }}">
            Back to Dashboard
        </a>

        <a class="button success-button" href="{{ route('cpj.gcta.create') }}">
            New Computation
                </a>
                <a class="button"
        href="{{ route('cpj.gcta.excel-comparison') }}">
            CPJ Excel Computation Comparison
        </a>

    </div>

    <form method="GET" action="{{ route('cpj.gcta.index') }}">

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Search PDL name or reference number"
        >

        <button type="submit">Search</button>

        <a href="{{ route('cpj.gcta.index') }}">
            Clear
        </a>

    </form>

    <div style="overflow-x:auto;margin-top:20px;">

        <table>

            <thead>
                <tr>
                    <th>Reference Number</th>
                    <th>PDL Name</th>
                    <th>Case Number</th>
                    <th>Computation Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($computations as $computation)

                    <tr>

                        <td>{{ $computation->reference_number }}</td>

                        <td>{{ $computation->pdl->full_name }}</td>

                        <td>{{ $computation->case_number ?? '—' }}</td>

                        <td>
                            {{ $computation->computation_date->format('M d, Y') }}
                        </td>

                        <td>{{ ucfirst($computation->status) }}</td>

                        <td>

                            <a href="{{ route('cpj.gcta.show', $computation) }}">
                                View
                            </a>

                            @if($computation->status === 'draft')

                                <a href="{{ route('cpj.gcta.edit', $computation) }}">
                                    Edit
                                </a>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            No computation records found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:20px;">
        {{ $computations->links() }}
    </div>

</div>

@endsection
