@extends('auth.app')

@section('title', 'Login - Homify')

@section('content')

<div class="auth-container">
    <div class="auth-card">

        <div class="auth-header">
            <h1>Homify</h1>
            <p>Find your comfortable place to stay with us.</p>
        </div>

        <div class="auth-title">
            <h2>Welcome Back!</h2>
            <p>Please log in to your Homify account.</p>
        </div>

        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email Address</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email address"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <div class="form-options">
                <label>
                    <input type="checkbox" name="remember">
                    Remember me
                </label>

                <a href="#">Forgot password?</a>
            </div>

            <button type="submit" class="btn-auth">
                Login
            </button>
        </form>

        <div class="auth-footer">
            <p>
                Don't have an account?
                <a href="{{ route('register') }}">Sign up now</a>
            </p>
        </div>

    </div>
</div>

@endsection