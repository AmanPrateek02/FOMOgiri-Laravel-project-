@extends('layouts.app')

@section('title', 'Set New Password')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md animate-slide-up">
        <div class="glass-card p-8 rounded-3xl border border-white/10 shadow-2xl relative overflow-hidden">
            {{-- Decorative background --}}
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-purple-500/10 blur-3xl rounded-full"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-blue-500/10 blur-3xl rounded-full"></div>

            <div class="text-center mb-8 relative">
                <div class="w-16 h-16 bg-purple-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-purple-500/30">
                    <span class="text-2xl animate-bounce">🔑</span>
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">New Password</h1>
                <p class="text-gray-400 mt-2">Enter the OTP sent to your email and choose a new password.</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5 relative">
                @csrf
                <input type="hidden" name="email" value="{{ request('email') }}">
                
                <div>
                    <label for="otp" class="block text-sm font-semibold text-gray-300 mb-2 ml-1">OTP Code</label>
                    <input type="text" name="otp" id="otp" maxlength="6" required
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-white text-center text-xl tracking-widest font-bold focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all"
                        placeholder="000000">
                    @error('otp')<p class="text-red-400 text-xs mt-1 ml-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-300 mb-2 ml-1">New Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                    @error('password')<p class="text-red-400 text-xs mt-1 ml-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                </div>

                <button type="submit" class="w-full btn-shimmer py-4 rounded-2xl text-white font-bold text-lg hover:scale-[1.02] active:scale-[0.98] transition-all mt-4">
                    Update Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
