<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Models\RegistrationApplication;
use App\Services\RegistrationSubmissionService;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function showStepOne(Request $request)
    {
        return view('auth.register', [
            'registration' => $request->session()->get('registration.step1', []),
        ]);
    }

    public function storeStepOne(Request $request)
    {
        $validated = $request->validate([
            'account_type' => ['required', Rule::in(['parent', 'learner'])],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'mobile_number' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        $request->session()->put('registration.step1', [
            'account_type' => $validated['account_type'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => strtolower($validated['email']),
            'mobile_number' => $validated['mobile_number'],
            'password_hash' => Hash::make($validated['password']),
        ]);

        $request->session()->forget('registration.step2');

        return redirect()->route('register.step2');
    }

    public function showStepTwo(Request $request)
    {
        if (! $request->session()->has('registration.step1')) {
            return redirect()->route('register');
        }

        return view('auth.register-step2', [
            'account' => $request->session()->get('registration.step1'),
            'savedLearners' => $request->session()->get('registration.step2.learners', []),
        ]);
    }

    public function storeStepTwo(Request $request)
    {
        $account = $request->session()->get('registration.step1');

        if (! $account) {
            return redirect()->route('register');
        }

        $validated = $request->validate([
            'learners' => ['required', 'array', 'min:1', 'max:10'],
            'learners.*.full_name' => ['required', 'string', 'max:200'],
            'learners.*.grade' => ['required', 'integer', 'between:7,12'],
            'learners.*.school_name' => ['required', 'string', 'max:200'],
        ]);

        if ($account['account_type'] === 'learner') {
            if (count($validated['learners']) !== 1) {
                return back()->withErrors([
                    'learners' => 'Independent learners can register only themselves.',
                ])->withInput();
            }

            $validated['learners'][0]['full_name'] =
                $account['first_name'] . ' ' . $account['last_name'];
        }

        $request->session()->put('registration.step2', [
            'learners' => array_values($validated['learners']),
            'subject' => 'Mathematics',
        ]);

        return redirect()->route('register.step3');
    }

    public function showStepThree(Request $request)
{
    $account = $request->session()->get('registration.step1');
    $classDetails = $request->session()->get('registration.step2');

    if (! $account) {
        return redirect()->route('register');
    }

    if (! $classDetails || empty($classDetails['learners'])) {
        return redirect()->route('register.step2');
    }

    $learnerCount = count($classDetails['learners']);
    $monthlyFee = 200.00;
    $totalMonthlyFee = $learnerCount * $monthlyFee;

    return view('auth.register-step3', [
        'account' => $account,
        'learners' => $classDetails['learners'],
        'learnerCount' => $learnerCount,
        'monthlyFee' => $monthlyFee,
        'totalMonthlyFee' => $totalMonthlyFee,
    ]);
}
public function submitRegistration(
    Request $request,
    RegistrationSubmissionService $registrationService
) {
    // Prevent a repeated submission from creating another account.
    if ($request->session()->has('registration.completed_id')) {
        return redirect()->route('register.confirmation');
    }

    $account = $request->session()->get('registration.step1');
    $classDetails = $request->session()->get('registration.step2');

    if (! $account) {
        return redirect()->route('register');
    }

    if (! $classDetails || empty($classDetails['learners'])) {
        return redirect()->route('register.step2');
    }

    $registration = $registrationService->submit(
        $account,
        $classDetails
    );

    // Save the completed registration ID in the session.
    $request->session()->put(
        'registration.completed_id',
        $registration->id
    );

    // Remove temporary registration details.
    $request->session()->forget([
        'registration.step1',
        'registration.step2',
    ]);

    // Sign in the newly created user.
    Auth::login($registration->user);
    $request->session()->regenerate();

    return redirect()->route('register.confirmation');
}

public function showConfirmation(Request $request)
{
    $registrationId = $request->session()->get(
        'registration.completed_id'
    );

    if (! $registrationId) {
        return redirect()->route('home');
    }

    $registration = RegistrationApplication::with([
        'learners.grade',
        'payments',
    ])->findOrFail($registrationId);

    // Ensure the authenticated user owns the registration.
    if (
        ! Auth::check() ||
        $registration->user_id !== Auth::id()
    ) {
        abort(403);
    }

    return view('auth.registration-confirmation', [
        'registration' => $registration,
    ]);
}
}