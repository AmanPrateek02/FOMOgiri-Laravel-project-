@extends('layouts.app')
@section('title', 'Edit Event')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="text-xs uppercase tracking-[0.35em] text-gray-500 mb-2">Manage Event</p>
            <h1 class="text-3xl font-black text-white">Edit Event</h1>
        </div>
        <a href="{{ route('events.show', $event) }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-300 hover:text-white transition-all" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);">
            View Event
        </a>
    </div>

    <div class="rounded-3xl p-6 md:p-8" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
        <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-1 ml-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                    class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-1 ml-1">Description *</label>
                <textarea name="description" rows="4" required
                    class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-1 ml-1">Category *</label>
                    <select name="category_id" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" class="bg-gray-900" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->icon }} {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-1 ml-1">New Image</label>
                    <input type="file" name="image" accept="image/*" class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white file:mr-4 file:py-1 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-500/20 file:text-purple-200 hover:file:bg-purple-500/30">
                    @if($event->image)
                        <p class="text-xs text-gray-400 mt-1 ml-1">Current image will be kept if no new image is uploaded.</p>
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-1 ml-1">Location *</label>
                <input type="text" name="location" value="{{ old('location', $event->location) }}" required
                    class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-1 ml-1">Latitude</label>
                    <input type="number" name="latitude" value="{{ old('latitude', $event->latitude) }}" step="any"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-1 ml-1">Longitude</label>
                    <input type="number" name="longitude" value="{{ old('longitude', $event->longitude) }}" step="any"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-1 ml-1">Starts At *</label>
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at->format('Y-m-d\TH:i')) }}" required
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-1 ml-1">Ends At</label>
                    <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}"
                        class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-bold text-white transition-all hover:-translate-y-0.5" style="background: linear-gradient(135deg, #8b5cf6, #ec4899); box-shadow: 0 10px 30px rgba(139,92,246,0.25);">💾 Save Changes</button>
                <a href="{{ route('events.show', $event) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-gray-300 hover:text-white transition-all" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
