<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Learner;
use App\Models\ParentProfile;
use App\Models\Payment;
use App\Models\RegistrationApplication;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationSubmissionService
{
    private const MONTHLY_FEE = 200.00;

    public function submit(array $account, array $classDetails): RegistrationApplication
    {
        if (! in_array($account['account_type'] ?? null, ['parent', 'learner'], true)) {
            throw ValidationException::withMessages([
                'account_type' => 'Invalid registration account type.',
            ]);
        }

        $learners = $classDetails['learners'] ?? [];

        if (! is_array($learners) || count($learners) < 1 || count($learners) > 10) {
            throw ValidationException::withMessages([
                'learners' => 'Please register between 1 and 10 learners.',
            ]);
        }

        if ($account['account_type'] === 'learner' && count($learners) !== 1) {
            throw ValidationException::withMessages([
                'learners' => 'Independent learners can only register themselves.',
            ]);
        }

        return DB::transaction(function () use ($account, $learners) {

            if (User::where('email', $account['email'])->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'This email address is already registered.',
                ]);
            }

            $user = new User();
            $user->name = trim($account['first_name'] . ' ' . $account['last_name']);
            $user->email = strtolower($account['email']);
            $user->password = $account['password_hash'];
            $user->role = $account['account_type'];
            $user->save();

            $parentProfile = null;

            if ($account['account_type'] === 'parent') {
                $parentProfile = ParentProfile::create([
                    'user_id' => $user->id,
                    'mobile_number' => $account['mobile_number'],
                ]);
            }

            $learnerCount = count($learners);
            $totalAmount = $learnerCount * self::MONTHLY_FEE;

            $registration = RegistrationApplication::create([
                'reference' => 'REG-' . strtoupper(Str::random(12)),
                'user_id' => $user->id,
                'account_type' => $account['account_type'],
                'learner_count' => $learnerCount,
                'monthly_fee' => self::MONTHLY_FEE,
                'total_amount' => $totalAmount,
                'status' => 'pending_payment',
                'submitted_at' => now(),
            ]);

            foreach ($learners as $learnerData) {
                $grade = Grade::where(
                    'grade_number',
                    $learnerData['grade']
                )->where('is_active', true)->first();

                if (! $grade) {
                    throw ValidationException::withMessages([
                        'grade' => 'One of the selected grades is unavailable.',
                    ]);
                }

                Learner::create([
                    'user_id' => $account['account_type'] === 'learner'
                        ? $user->id
                        : null,
                    'parent_profile_id' => $parentProfile?->id,
                    'registration_application_id' => $registration->id,
                    'grade_id' => $grade->id,
                    'full_name' => $account['account_type'] === 'learner'
                        ? $user->name
                        : $learnerData['full_name'],
                    'school_name' => $learnerData['school_name'],
                    'status' => 'pending_payment',
                ]);
            }

            Payment::create([
                'registration_application_id' => $registration->id,
                'payment_reference' => 'PAY-' . strtoupper(Str::random(16)),
                'gateway' => 'payfast',
                'amount' => $totalAmount,
                'currency' => 'ZAR',
                'status' => 'pending',
            ]);

            return $registration->load(['user', 'learners', 'payments']);
        });
    }
}