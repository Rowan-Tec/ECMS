<?php

namespace App\Services;

use App\Models\Payment;
use InvalidArgumentException;
use RuntimeException;

class PayFastService
{
    public function checkoutUrl(): string
    {
        return config('payfast.mode') === 'sandbox'
            ? config('payfast.sandbox_url')
            : config('payfast.live_url');
    }

    public function checkoutData(Payment $payment): array
    {
        if ($payment->status !== 'pending') {
            throw new InvalidArgumentException(
                'Only pending payments can be submitted to PayFast.'
            );
        }

        if ($payment->gateway !== 'payfast' || $payment->currency !== 'ZAR') {
            throw new InvalidArgumentException(
                'Invalid payment gateway or currency.'
            );
        }

        $merchantId = config('payfast.merchant_id');
        $merchantKey = config('payfast.merchant_key');

        if (empty($merchantId) || empty($merchantKey)) {
            throw new RuntimeException(
                'PayFast merchant credentials are not configured.'
            );
        }

        $registration = $payment->registrationApplication()
            ->with('user')
            ->firstOrFail();

        $nameParts = explode(' ', trim($registration->user->name), 2);

        $data = [
            'merchant_id' => (string) $merchantId,
            'merchant_key' => (string) $merchantKey,

            'return_url' => route('payments.success', [
                'payment' => $payment->id,
            ]),

            'cancel_url' => route('payments.cancel', [
                'payment' => $payment->id,
            ]),

            'notify_url' => route('payments.notify'),

            'name_first' => $nameParts[0],
            'name_last' => $nameParts[1] ?? '',

            'email_address' => $registration->user->email,

            'm_payment_id' => $payment->payment_reference,

            'amount' => number_format((float) $payment->amount, 2, '.', ''),

            'item_name' => 'FaciliMath Mathematics Tuition',

            'item_description' => 'Registration ' . $registration->reference,
        ];

        $data['signature'] = $this->generateSignature($data);

        return $data;
    }

    public function generateSignature(array $data): string
    {
        unset($data['signature']);

        $parts = [];

        foreach ($data as $key => $value) {
            if ($value === null || (string) $value === '') {
                continue;
            }

            $parts[] = $key . '=' . urlencode(trim((string) $value));
        }

        $signatureString = implode('&', $parts);

        $passphrase = (string) config('payfast.passphrase', '');

        if ($passphrase !== '') {
            $signatureString .= '&passphrase=' . urlencode(trim($passphrase));
        }

        return md5($signatureString);
    }
}