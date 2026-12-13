@extends('cpj.layout')

@section('title', 'Dashboard | CPJ')

@section('content')

<nav>

    <a href="{{ route('cpj.dashboard') }}">
        Dashboard
    </a>

    @if(auth()->user()->role === 'paralegal')
        <a href="{{ route('cpj.accounts.index') }}">
            Account Management
        </a>
    @endif

    <form method="POST"
          action="{{ route('cpj.logout') }}">

        @csrf

        <button type="submit" class="danger">
            Logout
        </button>

    </form>

</nav>

<div class="card">

    <h2>Welcome, {{ auth()->user()->name }}</h2>

    <p>Account Status: Approved</p>

    @if(auth()->user()->role === 'paralegal')

        <h3>Paralegal Dashboard</h3>

        <p>Manage personnel account requests.</p>

        <a class="button"
           href="{{ route('cpj.accounts.index') }}">
            Manage Accounts
        </a>

        <h4>Upcoming Modules</h4>

        <ul>
            <li>Court Case Management</li>
            <li>Court Hearing Management</li>
            <li>Weekly Reports</li>
            <li>Monthly Reports</li>
        </ul>

    @elseif(auth()->user()->role === 'rehabilitation')

        <h3>Rehabilitation Dashboard</h3>

        <h4>Upcoming Modules</h4>

        <ul>
            <li>Hospitalization Management</li>
            <li>Hospital Admission Records</li>
            <li>Hospitalization History</li>
        </ul>

    

@elseif(auth()->user()->role === 'records')

    <h3>Records Officer Dashboard</h3>

    <p>
        Manage PDL information, admission records
        and official registration documents.
    </p>

    <div style="display:flex;flex-wrap:wrap;gap:12px;">

        <a class="button"
           href="{{ route('cpj.pdls.index') }}">
            PDL Directory
        </a>

        <a class="button success-button"
           href="{{ route('cpj.pdls.create') }}">
            Register New PDL
        </a>

        <a class="button"
           href="{{ route('cpj.documents.index') }}">
            Official Document Generator
        </a>

        <a class="button" href="{{ route('cpj.documents.history') }}">
            Document Generation History
        </a>

        <a class="button" href="{{ route('cpj.gcta.index') }}">
            GCTA Computation Assistance
        </a>

    </div>

    <h4>Records Overview</h4>
    <p>Active registered PDL records: <strong>{{ $registeredPdlCount }}</strong></p>
    <p>Documents generated: <strong>{{ $generatedDocumentCount }}</strong></p>
    <p>Computation drafts awaiting review: <strong>{{ $pendingReviewCount }}</strong></p>

    <h4>Recent Admissions</h4>
    @if($recentAdmissions->isEmpty())
        <p>No active admissions recorded.</p>
    @else
        <ul>
        @foreach($recentAdmissions as $pdl)
            <li><a href="{{ route('cpj.pdls.show', $pdl) }}">{{ $pdl->full_name }}</a> — {{ $pdl->admission_date?->format('M d, Y') ?? 'Date unavailable' }}</li>
        @endforeach
        </ul>
    @endif

    <h4>Recent Document Activity</h4>
    @if($recentActivities->isEmpty())
        <p>No documents have been generated.</p>
    @else
        <ul>
        @foreach($recentActivities as $activity)
            <li>{{ $documents[$activity->document_type]['name'] ?? $activity->document_type }} for {{ $activity->pdl?->full_name ?? 'Unavailable PDL record' }} by {{ $activity->officer?->name ?? 'Unavailable account' }} ({{ $activity->created_at->timezone('Asia/Manila')->diffForHumans() }})</li>
        @endforeach
        </ul>
    @endif



    @endif

</div>

@endsection
