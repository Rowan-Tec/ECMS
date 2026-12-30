<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | FaciliMath Tutoring</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
</head>
<body>

<div class="auth-layout">

    <!-- LEFT PANEL -->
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

            <x-geometry-graph />
        </div>

        <div class="auth-brand-footer">
            KA-TRINITY / MATHEMATICS FOR GRADES 7–12
        </div>

    </section>

    <!-- RIGHT PANEL -->
    <main class="auth-form-panel">

        <header class="auth-header">

            <a href="{{ route('home') }}">
                <img
                    src="{{ asset('assets/images/logo/facilimath-logo.png.jpeg') }}"
                    alt="FaciliMath Tutoring"
                    class="auth-logo"
                >
            </a>

            <a href="{{ route('home') }}" class="back-link">
                ← Back to site
            </a>

        </header>

        <div class="auth-form-container">

            <div class="auth-card registration-card">

                <span class="auth-card-badge">STEP 1 OF 3</span>

                <h2>Create your account</h2>

                <p class="auth-card-description">
                    Choose who is registering, then enter your details.
                </p>

                <div class="registration-progress">
                    <div class="progress-step active">1&nbsp; Details</div>
                    <div class="progress-step">2&nbsp; Class</div>
                    <div class="progress-step">3&nbsp; Payment</div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('register.step1.store') }}"
                    id="registrationForm"
                >
                    @csrf

                    @php
                        $accountType = old(
                            'account_type',
                            $registration['account_type'] ?? 'parent'
                        );
                    @endphp

                    <!-- ACCOUNT TYPE -->
                    <div class="account-type-selector">

                        <label class="account-type-option">
                            <input
                                type="radio"
                                name="account_type"
                                value="parent"
                                {{ $accountType === 'parent' ? 'checked' : '' }}
                            >
                            <span>✓ &nbsp; Parent / Guardian</span>
                        </label>

                        <label class="account-type-option">
                            <input
                                type="radio"
                                name="account_type"
                                value="learner"
                                {{ $accountType === 'learner' ? 'checked' : '' }}
                            >
                            <span>♙ &nbsp; Independent learner</span>
                        </label>

                    </div>

                    <!-- NAME -->
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="first_name" class="form-label">
                                First name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="first_name"
                                name="first_name"
                                placeholder="e.g. Thandi"
                                value="{{ old('first_name', $registration['first_name'] ?? '') }}"
                                autocomplete="given-name"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="last_name" class="form-label">
                                Last name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="last_name"
                                name="last_name"
                                placeholder="e.g. Mokoena"
                                value="{{ old('last_name', $registration['last_name'] ?? '') }}"
                                autocomplete="family-name"
                                maxlength="100"
                                required
                            >
                        </div>

                        <!-- EMAIL -->
                        <div class="col-12">
                            <label for="email" class="form-label">
                                Email address
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                placeholder="you@example.com"
                                value="{{ old('email', $registration['email'] ?? '') }}"
                                autocomplete="email"
                                required
                            >
                        </div>

                        <!-- MOBILE -->
                        <div class="col-12">
                            <label for="mobile_number" class="form-label">
                                Mobile number
                            </label>

                            <input
                                type="tel"
                                class="form-control"
                                id="mobile_number"
                                name="mobile_number"
                                placeholder="e.g. 082 345 6789"
                                value="{{ old('mobile_number', $registration['mobile_number'] ?? '') }}"
                                autocomplete="tel"
                                maxlength="20"
                                required
                            >
                        </div>

                        <!-- PASSWORD -->
                        <div class="col-12">
                            <label for="password" class="form-label">
                                Password
                            </label>

                            <div class="password-wrapper">
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="At least 8 characters"
                                    autocomplete="new-password"
                                    minlength="8"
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

                        <!-- CONFIRM PASSWORD -->
                        <div class="col-12">
                            <label for="password_confirmation" class="form-label">
                                Confirm password
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Re-enter your password"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >
                        </div>

                    </div>

                    <button type="submit" class="btn auth-submit-btn mt-4">
                        Continue to class details →
                    </button>

                </form>

                <p class="auth-register-text">
                    Already registered?
                    <a href="{{ route('login') }}">Sign in</a>
                </p>

            </div>

        </div>

        <footer class="auth-footer">
            <span>© {{ date('Y') }} FaciliMath Tutoring</span>
            <a href="{{ route('home') }}#contact">Help & contact ↗</a>
        </footer>

    </main>

</div>

<script src="{{ asset('assets/js/register.js') }}"></script>

</body>
</html>