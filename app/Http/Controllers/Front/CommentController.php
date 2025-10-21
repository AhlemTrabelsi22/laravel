<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a new comment on a listing.
     */
    public function store(Request $request, Listing $listing)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $comment = ListingComment::create([
            'listing_id' => $listing->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Comment added successfully!');
    }

    /**
     * Update an existing comment.
     */
    public function update(Request $request, ListingComment $comment)
    {
        $user = Auth::user();
        
        // Only the comment author can edit
        if ($comment->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        $comment->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'body' => $comment->body,
            ]);
        }

        return back()->with('success', 'Comment updated successfully!');
    }

    /**
     * Delete a comment.
     */
    public function destroy(ListingComment $comment)
    {
        $user = Auth::user();
        
        // Only the comment author or admin can delete
        if ($comment->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $comment->delete();

        return back()->with('success', 'Comment deleted successfully!');
    }
}
