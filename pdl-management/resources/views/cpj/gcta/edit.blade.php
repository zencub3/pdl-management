@extends('cpj.layout')

@section('title', 'Edit GCTA Computation')

@section('content')

<div class="card">

    <h2>Edit GCTA Computation</h2>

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
            <strong>Status:</strong>
            {{ ucfirst($computation->status) }}
        </p>

    </div>

    @if($errors->any())

        <ul style="color:red;">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    @endif

    @if($computation->allowances()->exists())

        <p style="background:#fef3c7;padding:15px;">

            This computation contains allowance records.
            Create a new computation if the underlying
            computation information needs to change.

        </p>

    @else

        <form method="POST" action="{{ route('cpj.gcta.update', $computation) }}">

            @csrf

            @method('PUT')

            @include('cpj.gcta.form')

            <button type="submit">
                Update Computation
            </button>

        </form>

    @endif

</div>

@endsection
