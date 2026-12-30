<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing | FaciliMath</title>
</head>
<body>
    <h1>Payment processing</h1>

    <p>
        Thank you for returning from PayFast.
        Your payment is awaiting server-side verification.
    </p>

    <p>Reference: {{ $payment->payment_reference }}</p>

    <a href="{{ route('home') }}">Return to FaciliMath</a>
</body>
</html>