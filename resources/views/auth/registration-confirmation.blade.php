<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Submitted | FaciliMath Tutoring</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
</head>
<body>

<div class="auth-layout">

    <section class="auth-brand-panel">
        <div class="auth-brand-content">
            <span class="auth-brand-badge">
                FACILIMATH TUTORING
            </span>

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

    <main class="auth-form-panel">

        <header class="auth-header">
            <a href="{{ route('home') }}">
                <img
                    src="{{ asset('assets/images/logo/facilimath-logo.png') }}"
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

                <span class="auth-card-badge">
                    REGISTRATION SUBMITTED
                </span>

                <h2>You're almost there!</h2>

                <p class="auth-card-description">
                    Your FaciliMath registration has been saved successfully.
                    Your enrolment will be confirmed after payment verification.
                </p>

                <div class="payment-summary">

                    <div class="payment-summary-row">
                        <span>Registration reference</span>
                        <strong>{{ $registration->reference }}</strong>
                    </div>

                    <div class="payment-summary-row">
                        <span>Number of learners</span>
                        <strong>{{ $registration->learner_count }}</strong>
                    </div>

                    <div class="payment-summary-row payment-total">
                        <span>Amount pending</span>
                        <strong>
                            R{{ number_format($registration->total_amount, 2) }}
                        </strong>
                    </div>

                </div>

                <div class="payment-learners">
                    <h3>Registered learners</h3>

                    @foreach ($registration->learners as $learner)
                        <div class="payment-learner-row">
                            <span>{{ $learner->full_name }}</span>
                            <span>{{ $learner->grade->name }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="payment-notice">
                    <span>
                        <strong>Payment pending</strong><br>
                        Your account has been created, but your learner
                        registration is not yet confirmed.

                        Secure PayFast checkout will be available
                        after payment integration is completed.
                    </span>
                </div>
                @php
    $pendingPayment = $registration->payments
        ->firstWhere('status', 'pending');
@endphp

@if ($pendingPayment)
    <a
        href="{{ route('payments.checkout', $pendingPayment) }}"
        class="btn auth-submit-btn mt-4"
    >
        Pay securely with PayFast →
    </a>
@endif

                <a
                    href="{{ route(auth()->user()->dashboardRoute()) }}"
                    class="btn auth-submit-btn mt-4"
                >
                    Go to dashboard →
                </a>

            </div>
        </div>

        <footer class="auth-footer">
            <span>© {{ date('Y') }} FaciliMath Tutoring</span>
            <a href="{{ route('home') }}#contact">
                Help & contact ↗
            </a>
        </footer>

    </main>
</div>

</body>
</html>