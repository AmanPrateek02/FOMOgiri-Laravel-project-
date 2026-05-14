@extends('layouts.app')

@section('title', 'Verify OTP')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md animate-slide-up">
        <div class="glass-card p-8 rounded-3xl border border-white/10 shadow-2xl relative overflow-hidden">
            {{-- Decorative background --}}
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-purple-500/10 blur-3xl rounded-full"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-blue-500/10 blur-3xl rounded-full"></div>

            <div class="text-center mb-8 relative">
                <div class="w-16 h-16 bg-purple-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-purple-500/30">
                    <span class="text-2xl animate-pulse">✉️</span>
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">Verify OTP</h1>
                <p class="text-gray-400 mt-2">We've sent a 6-digit code to your email.</p>
            </div>

            <form action="{{ route('otp.verify.post') }}" method="POST" class="space-y-6 relative">
                @csrf
                <div>
                    <label for="otp" class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Verification Code</label>
                    <input type="text" name="otp" id="otp" maxlength="6" required
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-white text-center text-2xl tracking-[0.5em] font-black focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 transition-all placeholder:text-gray-600"
                        placeholder="000000">
                    @error('otp')
                        <p class="text-red-400 text-xs mt-2 ml-1 flex items-center gap-1">
                            <span>⚠️</span> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" class="w-full btn-shimmer py-4 rounded-2xl text-white font-bold text-lg hover:scale-[1.02] active:scale-[0.98] transition-all">
                    Verify Account
                </button>
            </form>

            <div class="mt-8 text-center relative pt-6 border-t border-white/5">
                <p class="text-gray-500 text-sm mb-4">Didn't receive the code?</p>
                <form action="{{ route('otp.resend') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-purple-400 font-bold hover:text-purple-300 transition-colors text-sm underline underline-offset-4">
                        Resend New Code
                    </button>
                </form>
            </div>
        </div>
        
        <p class="text-center mt-8 text-gray-500 text-sm">
            Wrong email? <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-white font-semibold hover:underline">Log out</a>
        </p>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
    </div>
</div>
@endsection
