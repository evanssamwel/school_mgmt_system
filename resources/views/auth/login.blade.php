@extends('layouts.frontend')

@section('content')

<main class="auth-page">
    <section class="auth-card">
        <div class="auth-brand">
            <div class="brand-mark" aria-hidden="true">S</div>
            <div>
                <p class="brand-eyebrow">School Management</p>
                <h1>Welcome back</h1>
            </div>
            <p class="auth-intro">Sign in to manage students, staff, classes, subjects and attendance.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf
            <div class="auth-field">
                <label for="emailaddress">Email address</label>
                <input type="email" name="email" id="emailaddress" value="{{ old('email') }}" placeholder="admin@demo.com" autocomplete="email" required autofocus>
                @error('email')
                    <p class="auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your password" autocomplete="current-password" required>
                @error('password')
                    <p class="auth-error">{{ $message }}</p>
                @enderror
            </div>

            <label class="auth-remember">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <span>Remember me</span>
            </label>

            <button class="auth-submit" type="submit">Sign in</button>

            <div class="demo-login">
                <span>Demo administrator</span>
                <strong>admin@demo.com</strong>
                <small>Password: 12345678</small>
            </div>
        </form>
    </section>
</main>

@endsection
