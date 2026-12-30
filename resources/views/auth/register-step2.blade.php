<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Class Details | FaciliMath Tutoring</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
</head>
<body>

<div class="auth-layout">

    <section class="auth-brand-panel">
        <div class="auth-brand-content">
            <span class="auth-brand-badge">FACILIMATH TUTORING</span>

            <h1 class="auth-brand-title">Maths made<br>simple.</h1>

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

                <span class="auth-card-badge">STEP 2 OF 3</span>

                <h2>Choose a class</h2>

                <p class="auth-card-description">
                    Tell us about the learner and select their mathematics grade.
                </p>

                <div class="registration-progress">
                    <div class="progress-step">1&nbsp; Details</div>
                    <div class="progress-step active">2&nbsp; Class</div>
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
                    action="{{ route('register.step2.store') }}"
                    id="classDetailsForm"
                >
                    @csrf

                    <div
                        id="learnersContainer"
                        data-account-type="{{ $account['account_type'] }}"
                        data-account-name="{{ $account['first_name'] }} {{ $account['last_name'] }}"
                    ></div>

                    @if ($account['account_type'] === 'parent')
                        <button
                            type="button"
                            class="btn btn-outline-primary w-100 mt-3"
                            id="addLearnerButton"
                        >
                            + Add another child
                        </button>
                    @endif

                    <button type="submit" class="btn auth-submit-btn mt-4">
                        Continue to payment →
                    </button>
                </form>

                <p class="auth-register-text">
                    Need to change something?
                    <a href="{{ route('register') }}">Back to details</a>
                </p>

            </div>
        </div>

        <footer class="auth-footer">
            <span>© {{ date('Y') }} FaciliMath Tutoring</span>
            <a href="{{ route('home') }}#contact">Help & contact ↗</a>
        </footer>

    </main>
</div>

<script>
    window.ecmsSavedLearners = @json(old('learners', $savedLearners));
</script>

<script src="{{ asset('assets/js/register.js') }}"></script>

</body>
</html>