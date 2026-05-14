<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(User $user): View
    {


        $events = $user->events()
            ->with('category')
            ->published()
            ->latest()
            ->paginate(12);

        $isFollowing = Auth::check() && Auth::user()->isFollowing($user);

        return view('profile.show', compact('user', 'events', 'isFollowing'));
    }

    public function edit(): View
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:users,username,'.$user->id],
            'bio' => ['nullable', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'profile_picture' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile-pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        $user->update($validated);

        return redirect()->route('profile.show', $user)->with('success', 'Profile updated.');
    }

    public function followers(User $user): View
    {
        $followerIds = $user->userFollowers()->pluck('follower_id');
        $followers = User::whereIn('id', $followerIds)->paginate(20);

        return view('profile.followers', compact('user', 'followers'));
    }

    public function following(User $user): View
    {
        $followingIds = $user->userFollowing()->pluck('following_id');
        $following = User::whereIn('id', $followingIds)->paginate(20);

        return view('profile.following', compact('user', 'following'));
    }

    public function suggestedUsers(): View
    {
        $currentUser = Auth::user();

        $followingIds = $currentUser->userFollowing()->pluck('following_id')->toArray();

        $suggestedUsers = User::whereNotIn('id', $followingIds)
            ->where('id', '!=', $currentUser->id)
            ->where('is_blocked', false)
            ->get()
            ->sortByDesc('followers_count')
            ->take(10);

        return view('profile.suggested', compact('suggestedUsers'));
    }
}
