<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StoryReadController extends Controller
{
    /**
     * Mark the story as read for the current user.
     */
    public function store(Request $request, Story $story): RedirectResponse
    {
        $request->user()->readStories()->syncWithoutDetaching([$story->id]);

        return back()->with('status', 'story-read');
    }

    /**
     * Mark the story as unread for the current user.
     */
    public function destroy(Request $request, Story $story): RedirectResponse
    {
        $request->user()->readStories()->detach($story->id);

        return back();
    }
}
