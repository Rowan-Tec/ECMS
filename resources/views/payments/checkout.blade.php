<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PayFast Checkout | FaciliMath Tutoring</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-body p-4 p-md-5 text-center">

            <h1 class="h3 fw-bold mb-3">
                Secure PayFast Checkout
            </h1>

            <p class="text-muted">
                You are about to pay for your FaciliMath registration.
            </p>

            <div class="alert alert-primary">
                <strong>Amount:</strong>
                R{{ number_format($payment->amount, 2) }}
            </div>

            <p class="small text-muted">
                Reference: {{ $payment->payment_reference }}
            </p>

            <form method="POST" action="{{ $checkoutUrl }}">

                @foreach ($checkoutData as $key => $value)
                    <input
                        type="hidden"
                        name="{{ $key }}"
                        value="{{ $value }}"
                    >
                @endforeach

                <button type="submit" class="btn btn-primary w-100 py-3">
                    Continue to PayFast →
                </button>

            </form>

            <a href="{{ route('register.confirmation') }}"
               class="btn btn-link mt-3">
                ← Back to registration
            </a>

        </div>
    </div>
</div>

</body>
</html>