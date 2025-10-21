<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingReaction;
use App\Enums\ReactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReactionController extends Controller
{
    /**
     * Toggle a like on a listing.
     * If user already liked, remove it. Otherwise, add it.
     */
    public function toggle(Request $request, Listing $listing)
    {
        $userId = Auth::id();
        
        // Check if user already has a like on this listing
        $existingReaction = ListingReaction::where('listing_id', $listing->id)
            ->where('user_id', $userId)
            ->first();

        if ($existingReaction) {
            // Remove the like
            $existingReaction->delete();
            $message = 'Like removed!';
            $hasReacted = false;
        } else {
            // Add the like
            ListingReaction::create([
                'listing_id' => $listing->id,
                'user_id' => $userId,
                'type' => ReactionType::LIKE,
            ]);
            $message = 'Like added!';
            $hasReacted = true;
        }

        // Return JSON for AJAX requests, or redirect for regular requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'likes_count' => $listing->reactions()->count(),
                'has_reacted' => $hasReacted,
            ]);
        }

        return back()->with('success', $message);
    }
}
