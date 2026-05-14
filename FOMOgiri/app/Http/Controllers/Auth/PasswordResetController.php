<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\OtpNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetCode(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'exists:users,email']]);

        $user = User::where('email', $request->email)->first();

        $otp = rand(100000, 999999);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        $user->notify(new OtpNotification($otp));

        return redirect()->route('password.reset.otp', ['email' => $request->email])
            ->with('status', 'We have emailed your password reset OTP code!');
    }

    public function showResetForm(Request $request): View
    {
        return view('auth.reset-password', ['email' => $request->email]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = User::where('email', $request->email)->first();

        if ((string) $user->otp_code === (string) $request->otp && $user->otp_expires_at->isFuture()) {
            $user->update([
                'password' => Hash::make($request->password),
                'otp_code' => null,
                'otp_expires_at' => null,
                'email_verified_at' => $user->email_verified_at ?? now(), // Also verify if not already
            ]);

            return redirect()->route('login')->with('status', 'Password has been reset successfully!');
        }

        return back()->withErrors(['otp' => 'The provided OTP is invalid or has expired.']);
    }
}
