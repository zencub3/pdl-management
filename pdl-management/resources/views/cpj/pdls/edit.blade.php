@extends('cpj.layout')

@section('title', 'Edit PDL Record')

@section('content')

<nav>
    <a href="{{ route('cpj.dashboard') }}">
        Dashboard
    </a>

    <a href="{{ route('cpj.pdls.index') }}">
        PDL Directory
    </a>
</nav>

<div class="card">

    <h2>Edit PDL Record</h2>

    <p>{{ $pdl->full_name }}</p>
    <p>{{ $pdl->pdl_number }}</p>

    <form method="POST"
          action="{{ route('cpj.pdls.update', $pdl) }}">

        @csrf
        @method('PUT')

        @include('cpj.pdls.form')

        <button type="submit" class="success-button">
            Save Changes
        </button>

        <a href="{{ route('cpj.pdls.show', $pdl) }}">
            Cancel
        </a>

    </form>

</div>

@endsection
