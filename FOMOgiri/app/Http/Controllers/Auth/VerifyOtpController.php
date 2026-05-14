<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\OtpNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VerifyOtpController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (Auth::user()->email_verified_at) {
            return redirect()->route('feed.index');
        }

        return view('auth.verify-otp');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $user = Auth::user();

        if ((string) $user->otp_code === (string) $request->otp && $user->otp_expires_at->isFuture()) {
            $user->update([
                'email_verified_at' => now(),
                'otp_code' => null,
                'otp_expires_at' => null,
            ]);

            return redirect()->route('feed.index')->with('success', 'Email verified successfully!');
        }

        return back()->withErrors(['otp' => 'The provided OTP is invalid or has expired.']);
    }

    public function resend(): RedirectResponse
    {
        $user = Auth::user();

        $otp = rand(100000, 999999);
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        $user->notify(new OtpNotification($otp));

        return back()->with('success', 'A new OTP has been sent to your email.');
    }
}
