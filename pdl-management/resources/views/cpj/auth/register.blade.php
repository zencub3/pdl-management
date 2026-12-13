@extends('cpj.layout')

@section('title', 'Registration | CPJ')

@section('content')

<div class="card auth-card">

    <h2>Account Registration</h2>

    <p>
        Your account must be validated by
        an authorized Paralegal Officer.
    </p>

    <form method="POST"
          action="{{ route('cpj.register.submit') }}">

        @csrf

        <label for="name">Full Name</label>

        <input type="text"
               id="name"
               name="name"
               value="{{ old('name') }}"
               required>

        <label for="email">Email Address</label>

        <input type="email"
               id="email"
               name="email"
               value="{{ old('email') }}"
               required>

        <label for="role">Requested Role</label>

        <select id="role" name="role" required>

            <option value="">Select a role</option>

            <option value="paralegal"
                @selected(old('role') === 'paralegal')>
                Paralegal Officer
            </option>

            <option value="rehabilitation"
                @selected(old('role') === 'rehabilitation')>
                Rehabilitation Officer
            </option>

            <option value="records"
                @selected(old('role') === 'records')>
                Records Officer
            </option>

        </select>

        <label for="password">Password</label>

        <input type="password"
               id="password"
               name="password"
               minlength="12"
               autocomplete="new-password"
               required>

        <label for="password_confirmation">
            Confirm Password
        </label>

        <input type="password"
               id="password_confirmation"
               name="password_confirmation"
               autocomplete="new-password"
               required>

        <button type="submit" class="full">
            Submit Account Request
        </button>

    </form>

    <p>
        Already registered?
        <a href="{{ route('cpj.login') }}">
            Return to login
        </a>
    </p>

</div>

@endsection
