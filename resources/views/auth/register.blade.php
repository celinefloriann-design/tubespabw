
@extends('auth.app')

@section('title', 'Register')

@section('content')

<div class="auth-container register-container">

    <div class="auth-card register-card">

        <div class="auth-header">
            <h1>Homify</h1>
            <p>Find your comfortable place to stay with us.</p>
        </div>

        <div class="auth-title">
            <h2>Create an Account</h2>
            <p>Join Homify and find your ideal place to stay.</p>
        </div>

        <form id="registerForm"
              action="{{ route('register.process') }}"
              method="POST">

            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    value="{{ old('name') }}"
                    required
                >

                @error('name')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    value="{{ old('email') }}"
                    required
                >

                @error('email')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    minlength="8"
                    required
                >

                @error('password')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Re-enter your password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="role">Register As</label>

                <select id="role" name="role" required>
                    <option value="" disabled
                        {{ old('role') ? '' : 'selected' }}>
                        Select account type
                    </option>

                    <option value="penyewa"
                        {{ old('role') == 'penyewa' ? 'selected' : '' }}>
                        Renter
                    </option>

                    <option value="pemilik_kos"
                        {{ old('role') == 'pemilik_kos' ? 'selected' : '' }}>
                        Property Owner
                    </option>
                </select>

                @error('role')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn-auth">
                Create Account
            </button>

        </form>

        <div class="auth-footer">
            <p>
                Already have an account?
                <a href="{{ route('login') }}">Login now</a>
            </p>
        </div>

    </div>

</div>

@endsection
