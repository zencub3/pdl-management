@extends('cpj.layout')

@section('title', 'Login | CPJ')

@section('content')

<div class="card auth-card">

    <h2>Personnel Login</h2>

    <p>Sign in to your authorized account.</p>

    <form method="POST"
          action="{{ route('cpj.login.submit') }}">

        @csrf

        <label for="email">Email Address</label>

        <input type="email"
               id="email"
               name="email"
               value="{{ old('email') }}"
               autocomplete="email"
               required>

        <label for="password">Password</label>

        <input type="password"
               id="password"
               name="password"
               autocomplete="current-password"
               required>

        <button type="submit" class="full">
            Login
        </button>

    </form>

    <p>
        Don't have an account?
        <a href="{{ route('cpj.register') }}">
            Request an account
        </a>
    </p>

</div>

@endsection
