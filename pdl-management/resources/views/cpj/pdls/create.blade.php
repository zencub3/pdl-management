@extends('cpj.layout')

@section('title', 'PDL Registration')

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

    <h2>PDL Registration</h2>

    <p>Admission Interview and Personal Information</p>

    <p>Fields marked with * are required.</p>

    <form method="POST"
          action="{{ route('cpj.pdls.store') }}">

        @csrf

        @include('cpj.pdls.form')

        <button type="submit" class="success-button">
            Register PDL
        </button>

        <a href="{{ route('cpj.pdls.index') }}">
            Cancel
        </a>

    </form>

</div>

@endsection
