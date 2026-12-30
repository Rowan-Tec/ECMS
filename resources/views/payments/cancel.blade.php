<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Cancelled | FaciliMath</title>
</head>
<body>
    <h1>Payment not completed</h1>

    <p>
        You returned without completing checkout.
        Your registration remains pending payment.
    </p>

    <p>Reference: {{ $payment->payment_reference }}</p>

    <a href="{{ route('home') }}">Return to FaciliMath</a>
</body>
</html>