<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Models\User;
use App\Notifications\EmailVerificationCodeNotification;
use App\Services\LocalizedPrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /** @throws ValidationException */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'account_type' => ['required', 'in:student,teacher'],
            'country' => ['nullable', 'string', 'max:100'],
            'native_language' => ['nullable', 'string', 'max:100'],
            'learning_goal' => ['nullable', 'string', 'max:160'],
        ]);

        $role = $request->account_type === 'teacher' ? 'teacher' : 'student';
        $temp = new User(['country' => $request->country]);
        $code = (string) random_int(100000, 999999);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'status' => 'active',
            'country' => $request->country,
            'native_language' => $request->native_language,
            'learning_goal' => $request->learning_goal,
            'preferred_currency' => LocalizedPrice::currency($temp),
            'email_verification_code' => Hash::make($code),
            'email_verification_code_expires_at' => now()->addMinutes(15),
        ]);

        if ($role === 'teacher') {
            TeacherProfile::create([
                'user_id' => $user->id,
                'headline' => 'Japanese tutor',
                'is_approved' => false,
            ]);
        }

        Auth::login($user);

        // Local development convenience: show the code on-screen only locally/debug.
        $showDevCode = app()->environment('local') || (bool) config('app.debug');
        if ($showDevCode) {
            session(['dev_verification_code' => $code]);
        }

        try {
            $user->notify(new EmailVerificationCodeNotification($code));
        } catch (\Throwable $e) {
            report($e);

            if (! $showDevCode) {
                return redirect()->route('verification.code.notice')
                    ->with('error', 'Your account was created, but the verification email could not be sent. Please use Resend after checking the mail settings.');
            }
        }

        return redirect()->route('verification.code.notice')
            ->with('success', $showDevCode
                ? 'Local test mode is active. Use the verification code shown below.'
                : 'A 6-digit verification code was sent to your email.');
    }
}
