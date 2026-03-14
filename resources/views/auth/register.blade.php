@extends('layouts.modern')

@section('title', 'Register - LV Bookstore')

@push('styles')
<style>
    .auth-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 200px);
        padding: 2rem 0;
    }

    .auth-card {
        width: 100%;
        max-width: 500px;
        padding: 3rem;
        background: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 24px;
        backdrop-filter: blur(16px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
    }

    .auth-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .auth-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .auth-header p {
        color: var(--text-muted);
        font-size: 0.95rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text-main);
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        background: rgba(0, 0, 0, 0.03);
        border: 1px solid var(--card-border);
        color: var(--text-main);
        padding: 0.9rem 1.2rem;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.2);
    }

    .form-control.is-invalid {
        border-color: #ef4444;
    }

    .invalid-feedback {
        display: block;
        color: #f87171;
        font-size: 0.85rem;
        margin-top: 0.5rem;
    }

    .btn-submit {
        width: 100%;
        height: 50px;
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
        margin-top: 1rem;
    }

    .auth-footer {
        text-align: center;
        font-size: 0.95rem;
        color: var(--text-muted);
    }

    .auth-footer a {
        color: var(--text-main);
        text-decoration: none;
        font-weight: 500;
        margin-left: 0.3rem;
    }

    .auth-footer a:hover {
        text-decoration: underline;
    }

    .animate-in {
        animation: fadeIn 0.4s ease-out forwards;
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card animate-in">
        <div class="auth-header">
            <h1>Create Account</h1>
            <p>Join LV Bookstore to reserve and manage books</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">{{ __('Full Name') }}</label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="John Doe">

                @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">{{ __('Email Address') }}</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com">

                @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">{{ __('Password') }}</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Create a strong password">

                @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password-confirm">{{ __('Confirm Password') }}</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat your password">
            </div>

            <button type="submit" class="btn-primary btn-submit">
                {{ __('Create Account') }}
            </button>

            @if (Route::has('login'))
            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>
            @endif
        </form>
    </div>
</div>
@endsection