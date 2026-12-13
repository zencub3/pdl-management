@extends('cpj.layout')

@section('title', 'PDL Directory')

@section('content')

<nav>
    <a href="{{ route('cpj.dashboard') }}">
        Dashboard
    </a>

    <a class="button"
       href="{{ route('cpj.pdls.create') }}">
        + Register PDL
    </a>
</nav>

<div class="card">

    <h2>PDL Directory</h2>

    <p>Manage registered PDL records.</p>

    <form method="GET"
          action="{{ route('cpj.pdls.index') }}"
          style="display:flex;gap:10px;margin-bottom:20px;">

        <input type="search"
               name="search"
               value="{{ $search }}"
               placeholder="Search PDL name or ID">

        <button type="submit">
            Search
        </button>

        <a class="button"
           href="{{ route('cpj.pdls.index') }}">
            Reset
        </a>

    </form>

    <p>Total matching records: {{ $pdls->total() }}</p>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>PDL Number</th>
                    <th>Full Name</th>
                    <th>Age</th>
                    <th>Sex</th>
                    <th>Admission Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pdls as $pdl)

                    <tr>

                        <td>{{ $pdl->pdl_number }}</td>

                        <td>{{ $pdl->full_name }}</td>

                        <td>{{ $pdl->age ?? '—' }}</td>

                        <td>{{ $pdl->sex ?? '—' }}</td>

                        <td>
                            {{ $pdl->admission_date->format('M d, Y') }}
                        </td>

                        <td>

                            <a class="button"
                               href="{{ route('cpj.pdls.show', $pdl) }}">
                                View
                            </a>

                            <a class="button"
                               href="{{ route('cpj.pdls.edit', $pdl) }}">
                                Edit
                            </a>

                            <a class="button"
                               href="{{ route('cpj.documents.registration', $pdl) }}">
                                Print
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            No matching PDL records found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:20px;">
        {{ $pdls->links() }}
    </div>

</div>

@endsection
