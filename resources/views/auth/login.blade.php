<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | FaciliMath Tutoring</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>
<body>

<div class="auth-layout">

    <!-- LEFT BRANDING PANEL -->
    <section class="auth-brand-panel">

        <div class="auth-brand-content">

            <span class="auth-brand-badge">FACILIMATH TUTORING</span>

            <h1 class="auth-brand-title">
                Maths made<br>simple.
            </h1>

            <p class="auth-brand-description">
                Weekend mathematics tutoring for Grades 7–12.
                Keep classes, payments and progress together in one place.
            </p>

            <!-- Geometry illustration will be added next -->
            <x-geometry-graph />

        </div>

        <div class="auth-brand-footer">
            KA-TRINITY &nbsp; / &nbsp; MATHEMATICS FOR GRADES 7–12
        </div>

    </section>

    <!-- RIGHT LOGIN PANEL -->
    <main class="auth-form-panel">

        <header class="auth-header">

            <a href="{{ url('/') }}" class="auth-logo-link">
                <img
                    src="{{ asset('assets/images/logo/facilimath-logo.png.jpeg') }}"
                    alt="FaciliMath Tutoring"
                    class="auth-logo"
                >
            </a>

            <a href="{{ url('/') }}" class="back-link">
                ← Back to site
            </a>

        </header>

        <div class="auth-form-container">

            <div class="auth-card">

                <span class="auth-card-badge">ACCOUNT ACCESS</span>

                <h2>Welcome back</h2>

                <p class="auth-card-description">
                    Sign in to your FaciliMath account.
                </p>

                @if (session('status'))
    <div class="alert alert-success" role="status">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email address
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="you@example.com"
                            autocomplete="email"
                            required
                            value="{{ old('email') }}"
                        >
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password
                        </label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                Show
                            </button>
                        </div>
                    </div>

                    <!-- REMEMBER / FORGOT -->
                    <div class="auth-options">

                        <label class="remember-label">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>

                        <a href="#" class="forgot-link">
                            Forgot password?
                        </a>

                    </div>

                    <!-- SUBMIT -->
                    <button type="submit" class="btn auth-submit-btn">
                        Sign in →
                    </button>

                </form>

                <p class="auth-register-text">
                    New to FaciliMath?
                    <a href="{{ route('register') }}">Create an account</a>
                </p>

            </div>

        </div>

        <footer class="auth-footer">
            <span>© {{ date('Y') }} FaciliMath Tutoring</span>
            <a href="{{ url('/#contact') }}">Help & contact ↗</a>
        </footer>

    </main>

</div>

<script src="{{ asset('assets/js/auth.js') }}"></script>

</body>
</html>