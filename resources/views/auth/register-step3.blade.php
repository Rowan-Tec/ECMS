<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Payment | FaciliMath Tutoring</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
</head>
<body>

<div class="auth-layout">

    <!-- LEFT BRAND PANEL -->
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

                <span class="auth-card-badge">STEP 3 OF 3</span>

                <h2>Set up your first payment</h2>

                <p class="auth-card-description">
    Review your tuition fees and complete your registration
    securely through PayFast.
</p>

                <!-- PROGRESS -->
                <div class="registration-progress">
                    <div class="progress-step">1&nbsp; Details</div>
                    <div class="progress-step">2&nbsp; Class</div>
                    <div class="progress-step active">3&nbsp; Payment</div>
                </div>

                <!-- MONTHLY FEE -->
                <div class="payment-summary">

                    <div class="payment-summary-row">
                        <span>Monthly mathematics fee</span>
                        <strong>R{{ number_format($monthlyFee, 2) }}</strong>
                    </div>

                    <div class="payment-summary-row">
                        <span>Number of learners</span>
                        <strong>{{ $learnerCount }}</strong>
                    </div>

                    <hr>

                    <div class="payment-summary-row payment-total">
                        <span>Total monthly tuition</span>
                        <strong>R{{ number_format($totalMonthlyFee, 2) }}</strong>
                    </div>

                </div>

                <!-- REGISTERED LEARNERS -->
                <div class="payment-learners">
                    <h3>Registration summary</h3>

                    @foreach ($learners as $learner)
                        <div class="payment-learner-row">
                            <span>{{ $learner['full_name'] }}</span>
                            <span>Grade {{ $learner['grade'] }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- PAYMENT FORM -->
                <!-- PAYFAST PAYMENT SECTION -->
<div class="payfast-payment-section">

    <div class="payfast-payment-notice">
        <span class="payfast-lock-icon">🔒</span>

        <div>
            <strong>Secure online payment</strong>
            <p>
                Complete your registration using PayFast.
                You will be redirected to PayFast's secure checkout
                to pay your tuition.
            </p>
        </div>
    </div>

    <div class="payfast-total">
        <span>Total amount payable</span>
        <strong>R{{ number_format($totalMonthlyFee, 2) }}</strong>
    </div>

   <form method="POST" action="{{ route('register.submit') }}">
    @csrf

    <button type="submit" class="btn auth-submit-btn mt-3">
        Submit registration →
    </button>
</form>

    <p class="payfast-help-text">
        Secure checkout will be enabled once the PayFast
        payment backend is connected.
    </p>

</div>

                <p class="auth-register-text">
                    Need to update learner details?
                    <a href="{{ route('register.step2') }}">Back to class</a>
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