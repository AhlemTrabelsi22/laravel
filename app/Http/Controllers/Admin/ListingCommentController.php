<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingComment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListingCommentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display all comments for a specific listing
     */
    public function index(Request $request, Listing $listing)
    {
        $query = $listing->comments()
            ->with('user')
            ->latest();

        // Search filter
        if ($request->filled('q')) {
            $query->where('body', 'like', '%' . $request->q . '%');
        }

        // User filter
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $comments = $query->paginate(10)->withQueryString();
        $users = User::select('id', 'name')->orderBy('name')->get();

        return view('admin.comments.index', compact('listing', 'comments', 'users'));
    }

    /**
     * Show the form for creating a new comment
     */
    public function create(Listing $listing)
    {
        $users = User::select('id', 'name')->orderBy('name')->get();
        $currentUser = Auth::user();
        
        return view('admin.comments.create', compact('listing', 'users', 'currentUser'));
    }

    /**
     * Store a newly created comment
     */
    public function store(Request $request, Listing $listing)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'body' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $comment = ListingComment::create([
            'listing_id' => $listing->id,
            'user_id' => $validated['user_id'],
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('admin.listings.comments.index', $listing)
            ->with('ok', 'Comment created successfully');
    }

    /**
     * Show the form for editing a comment
     */
    public function edit(Listing $listing, ListingComment $comment)
    {
        // Ensure the comment belongs to the listing
        if ($comment->listing_id !== $listing->id) {
            abort(404);
        }

        $users = User::select('id', 'name')->orderBy('name')->get();
        
        return view('admin.comments.edit', compact('listing', 'comment', 'users'));
    }

    /**
     * Update the specified comment
     */
    public function update(Request $request, Listing $listing, ListingComment $comment)
    {
        // Ensure the comment belongs to the listing
        if ($comment->listing_id !== $listing->id) {
            abort(404);
        }

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'body' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $comment->update($validated);

        return redirect()
            ->route('admin.listings.comments.index', $listing)
            ->with('ok', 'Comment updated successfully');
    }

    /**
     * Remove the specified comment
     */
    public function destroy(Listing $listing, ListingComment $comment)
    {
        // Ensure the comment belongs to the listing
        if ($comment->listing_id !== $listing->id) {
            abort(404);
        }

        $comment->delete();

        return back()->with('ok', 'Comment deleted successfully');
    }
}
