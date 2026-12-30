<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PayFastService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function checkout(
        Payment $payment,
        PayFastService $payFastService
    ) {
        $registration = $payment->registrationApplication;

        if ($registration->user_id !== auth()->id()) {
            abort(403, 'You are not authorised to access this payment.');
        }

        if ($payment->status !== 'pending') {
            return redirect()
                ->route('register.confirmation')
                ->with('error', 'This payment is no longer pending.');
        }

        $checkoutData = $payFastService->checkoutData($payment);

        return view('payments.checkout', [
            'payment' => $payment,
            'checkoutUrl' => $payFastService->checkoutUrl(),
            'checkoutData' => $checkoutData,
        ]);
    }

    public function success(Payment $payment)
    {
        return view('payments.success', [
            'payment' => $payment,
        ]);
    }

    public function cancel(Payment $payment)
    {
        return view('payments.cancel', [
            'payment' => $payment,
        ]);
    }

    public function notify(Request $request)
    {
        // Secure PayFast ITN verification will be implemented next.
        // Never mark a payment successful here without verification.

        return response('Notification received', 200);
    }
}