@extends('cpj.layout')

@section('title', 'Account Management | CPJ')

@section('content')

<nav>

    <a href="{{ route('cpj.dashboard') }}">
        Back to Dashboard
    </a>

</nav>

<div class="card">

    <h2>Account Management</h2>

    <p>Review and validate personnel account requests.</p>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $user)

                    <tr>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        <td>{{ ucfirst($user->role ?? 'Unassigned') }}</td>

                        <td>{{ ucfirst($user->status) }}</td>

                        <td>

                            @if($user->status === 'pending')

                                <form class="inline"
                                    method="POST"
                                    action="{{ route('cpj.accounts.approve', $user) }}"
                                    onsubmit="return confirm('Confirm personnel identity and requested role before approving. Continue?')">

                                    @csrf

                                    <button class="success-button">
                                        Approve
                                    </button>

                                </form>

                                <form class="inline"
                                    method="POST"
                                    action="{{ route('cpj.accounts.reject', $user) }}"
                                    onsubmit="return confirm('Reject this account?')">

                                    @csrf

                                    <button class="danger">
                                        Reject
                                    </button>

                                </form>

                            @elseif(
                                $user->status === 'approved' &&
                                $user->role !== 'paralegal' &&
                                $user->id !== auth()->id()
                            )

                                <form class="inline"
                                    method="POST"
                                    action="{{ route('cpj.accounts.suspend', $user) }}"
                                    onsubmit="return confirm('Suspend this account?')">

                                    @csrf

                                    <button class="danger">
                                        Suspend
                                    </button>

                                </form>

                            @else

                                No available actions

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            No registered accounts.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $users->links() }}

</div>

@endsection
