@extends('layouts.app')
@section('title', 'Create Event')

@section('content')
<div class="max-w-3xl mx-auto animate-slide-up">
    <div class="flex items-center gap-4 mb-8">
        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl" style="background: rgba(168,85,247,0.15); border: 1px solid rgba(168,85,247,0.25);">
            ✨
        </div>
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight">Create New Event</h1>
            <p class="text-gray-400">Share your event with the FOMOgiri community</p>
        </div>
    </div>

    <div class="glass-card rounded-3xl p-8 border border-white/10 shadow-2xl relative overflow-hidden">
        {{-- Decorative background --}}
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-purple-500/10 blur-3xl rounded-full"></div>
        
        <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="space-y-6 relative">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Event Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Give it a catchy name"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3.5 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all @error('title') ring-2 ring-red-500/50 @enderror">
                    @error('title')<p class="text-red-400 text-xs mt-2 ml-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Description *</label>
                    <textarea name="description" rows="4" required placeholder="What's the plan? Let people know what to expect."
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3.5 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all @error('description') ring-2 ring-red-500/50 @enderror">{{ old('description') }}</textarea>
                    @error('description')<p class="text-red-400 text-xs mt-2 ml-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Category *</label>
                        @if($categories->isEmpty())
                            <div class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3.5 text-yellow-300 text-sm">
                                No categories available. An admin can create categories in the dashboard.
                            </div>
                        @else
                            <select name="category_id" required
                                class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3.5 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all appearance-none @error('category_id') ring-2 ring-red-500/50 @enderror">
                                <option value="" class="bg-gray-900">Select category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }} class="bg-gray-900">
                                        {{ $category->icon }} {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<p class="text-red-400 text-xs mt-2 ml-1">{{ $message }}</p>@enderror
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Event Image</label>
                        <input type="file" name="image" accept="image/*"
                            class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-2.5 text-white text-sm file:mr-4 file:py-1 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-500/20 file:text-purple-200 hover:file:bg-purple-500/30 transition-all">
                        @error('image')<p class="text-red-400 text-xs mt-2 ml-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Location *</label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-500">📍</span>
                        <input type="text" name="location" value="{{ old('location') }}" required placeholder="e.g. Central Park, New York"
                            class="w-full bg-white/5 border border-white/10 rounded-2xl pl-12 pr-5 py-3.5 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all @error('location') ring-2 ring-red-500/50 @enderror">
                    </div>
                    @error('location')<p class="text-red-400 text-xs mt-2 ml-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-6 p-4 rounded-2xl bg-white/5 border border-white/5">
                    <div class="col-span-2 flex items-center justify-between ml-1 mb-2">
                        <div class="text-xs font-bold text-gray-500 uppercase tracking-widest">Coordinates (Optional)</div>
                        <button type="button" onclick="getLocation()" class="text-[10px] font-bold text-purple-400 hover:text-purple-300 transition-colors uppercase tracking-widest flex items-center gap-1">
                            <span>🎯</span> Use My Location
                        </button>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 mb-1 ml-1">LATITUDE</label>
                        <input type="number" name="latitude" id="lat" value="{{ old('latitude') }}" step="any" placeholder="28.6139"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 mb-1 ml-1">LONGITUDE</label>
                        <input type="number" name="longitude" id="lng" value="{{ old('longitude') }}" step="any" placeholder="77.2090"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                    </div>
                </div>

                <script>
                    function getLocation() {
                        if (navigator.geolocation) {
                            navigator.geolocation.getCurrentPosition(position => {
                                document.getElementById('lat').value = position.coords.latitude.toFixed(6);
                                document.getElementById('lng').value = position.coords.longitude.toFixed(6);
                            }, error => {
                                alert("Unable to retrieve location. Please check permissions.");
                            });
                        } else {
                            alert("Geolocation is not supported by this browser.");
                        }
                    }
                </script>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Starts At *</label>
                        <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required
                            class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3.5 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all @error('starts_at') ring-2 ring-red-500/50 @enderror">
                        @error('starts_at')<p class="text-red-400 text-xs mt-2 ml-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Ends At</label>
                        <input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}"
                            class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-3.5 text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="flex-1 btn-shimmer text-white font-bold py-4 rounded-2xl shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all">
                    Launch Event 🚀
                </button>
                <a href="{{ route('events.index') }}" class="px-8 py-4 rounded-2xl border border-white/10 text-gray-400 font-semibold hover:bg-white/5 hover:text-white transition-all text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
