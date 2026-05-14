<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        /** @var Collection<int, User> $conversations */
        $receivedIds = Message::where('receiver_id', $user->id)->pluck('sender_id')->toArray();
        $sentIds = Message::where('sender_id', $user->id)->pluck('receiver_id')->toArray();
        
        $conversationIds = array_unique(array_merge($receivedIds, $sentIds));
        
        $conversations = User::whereIn('_id', $conversationIds)->get();

        return view('messages.index', compact('conversations'));
    }

    public function show(User $user): View
    {
        $currentUser = Auth::user();

        $messages = Message::where(function ($q) use ($currentUser, $user) {
            $q->where('sender_id', $currentUser->id)->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($currentUser, $user) {
            $q->where('sender_id', $user->id)->where('receiver_id', $currentUser->id);
        })->orderBy('created_at')->get();

        // Mark received messages as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $currentUser->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('messages.show', compact('user', 'messages'));
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'body' => $validated['body'],
        ]);

        return back();
    }
}
