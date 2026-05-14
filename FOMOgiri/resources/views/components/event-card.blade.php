<div class="card-hover rounded-2xl overflow-hidden group relative" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
    <a href="{{ route('events.show', $event) }}" aria-label="Open {{ $event->title }}" class="absolute inset-0 z-10 rounded-2xl"></a>
    <div class="relative overflow-hidden">
        <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
            class="w-full h-44 object-cover transition-transform duration-500 group-hover:scale-110">
        {{-- Category badge --}}
        <div class="absolute top-3 left-3 z-20">
            <span class="text-xs font-bold px-3 py-1 rounded-full backdrop-blur-md"
                style="background: {{ $event->category->color }}33; color: {{ $event->category->color }}; border: 1px solid {{ $event->category->color }}44;">
                {{ $event->category->icon }} {{ $event->category->name }}
            </span>
        </div>
        {{-- Date badge --}}
        <div class="absolute top-3 right-3 z-20 glass rounded-xl px-2.5 py-1.5 text-center">
            <p class="text-xs font-bold text-white leading-none">{{ $event->starts_at->format('d') }}</p>
            <p class="text-xs text-gray-300 uppercase leading-none mt-0.5">{{ $event->starts_at->format('M') }}</p>
        </div>
        {{-- Gradient overlay --}}
        <div class="absolute inset-0 z-0 bg-linear-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
    </div>

    <div class="p-4 relative z-20">
        <a href="{{ route('events.show', $event) }}" class="font-bold text-white hover:text-purple-300 transition-colors line-clamp-2 block text-sm leading-snug">
            {{ $event->title }}
        </a>
        <p class="text-xs text-gray-500 mt-1.5 flex items-center gap-1">
            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
            {{ Str::limit($event->location, 28) }}
        </p>

        <div class="flex items-center justify-between mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.06);">
            <div class="flex items-center gap-3 text-xs text-gray-500">
                    <button type="button" onclick="toggleLikeCard({{ $event->id }}, this)" class="flex items-center gap-1 hover:text-pink-400 transition-colors" style="background: transparent; border: 0; padding: 0;">
                        ❤️ <span id="likes-count-{{ $event->id }}">{{ $event->likes_count }}</span>
                    </button>
                    <a href="{{ route('events.show', $event) }}" class="flex items-center gap-1">💬 {{ $event->comments_count }}</a>
                    <span class="flex items-center gap-1">👥 {{ $event->attendees_count }}</span>
                </div>
            <a href="{{ route('profile.show', $event->user) }}" class="flex items-center gap-1.5 hover:opacity-80 transition-opacity">
                <img src="{{ $event->user->profile_picture_url }}" class="w-5 h-5 rounded-full object-cover" alt="">
                <span class="text-xs text-gray-400">{{ $event->user->name }}</span>
            </a>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
    if (!window.toggleLikeCard) {
        async function toggleLikeCard(eventId, btn) {
            try {
                const res = await fetch(`/events/${eventId}/like`, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
                });

                if (!res.ok) return;

                const data = await res.json();
                const countEl = document.getElementById(`likes-count-${eventId}`);
                if (countEl) countEl.textContent = data.likes_count;

                if (data.liked) {
                    btn.style.color = '#f472b6';
                } else {
                    btn.style.color = '';
                }
            } catch (err) {
                console.error('Error toggling like (card)', err);
            }
        }
        window.toggleLikeCard = toggleLikeCard;
    }
    </script>
    @endpush
@endonce
