<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\EmailVerificationCodeNotification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmailVerificationCodeController extends Controller
{
    public function show(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route(in_array($request->user()->role, ['admin', 'super_admin'], true) ? 'admin.dashboard' : 'dashboard');
        }

        return view('auth.verify-code');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route(in_array($request->user()->role, ['admin', 'super_admin'], true) ? 'admin.dashboard' : 'dashboard');
        }

        $invalid = ! $user->email_verification_code
            || ! $user->email_verification_code_expires_at
            || now()->greaterThan($user->email_verification_code_expires_at)
            || ! Hash::check($request->code, $user->email_verification_code);

        if ($invalid) {
            return back()->withErrors(['code' => 'The verification code is invalid or expired.']);
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        $user->forceFill([
            'email_verification_code' => null,
            'email_verification_code_expires_at' => null,
        ])->save();

        session()->forget('dev_verification_code');

        if (in_array($user->role, ['admin', 'super_admin'], true)) {
            $request->session()->forget('url.intended');
            return redirect()->route('admin.dashboard')->with('success', 'Email verified successfully.');
        }

        return redirect()->route('placement-test.index')
            ->with('success', 'Email verified successfully.');
    }

    public function resend(Request $request)
    {
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route(in_array($request->user()->role, ['admin', 'super_admin'], true) ? 'admin.dashboard' : 'dashboard');
        }
        $code = (string) random_int(100000, 999999);

        $user->forceFill([
            'email_verification_code' => Hash::make($code),
            'email_verification_code_expires_at' => now()->addMinutes(15),
        ])->save();

        $request->session()->forget('dev_verification_code');

        try {
            $user->notify(new EmailVerificationCodeNotification($code));
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Could not send email. Please try again later.');
        }

        return back()->with('success', 'A new verification code was sent.');
    }
}
