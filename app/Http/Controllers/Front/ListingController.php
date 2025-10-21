<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListingRequest;
use App\Models\Category;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with(['user', 'category'])
            ->withCount(['comments', 'reactions'])
            ->active()
            ->search($request->q)
            ->category($request->category_id)
            ->type($request->type)
            ->condition($request->condition)
            ->city($request->city);

        // Sorting
        $sort = $request->sort ?? 'latest';
        match($sort) {
            'oldest'     => $query->oldest(),
            'price_low'  => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            default      => $query->latest(),
        };

        $listings = $query->paginate(10)->withQueryString();
        
        $categories = Category::active()
            ->withCount('listings')
            ->orderBy('name')
            ->get();

        return view('front.listings.index-template', compact('listings', 'categories'));
    }

    public function show(Listing $listing)
    {
        // Load relationships for better performance
        $listing->load([
            'user', 
            'category.parent',
            'comments' => fn($q) => $q->with('user')->latest(),
            'reactions'
        ]);

        return view('front.listings.show', compact('listing'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('front.listings.create', compact('categories'));
    }

    public function store(ListingRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('listings','public');
        }

        $listing = Listing::create($data);
        return redirect()->route('listings.show', $listing)->with('ok','Listing created');
    }

    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);
        $categories = Category::active()->orderBy('name')->get();
        return view('front.listings.edit', compact('listing','categories'));
    }

    public function update(ListingRequest $request, Listing $listing)
    {
        $this->authorize('update', $listing);

        $data = $request->validated();
        if ($request->hasFile('cover_image')) {
            if ($listing->cover_image) Storage::disk('public')->delete($listing->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('listings','public');
        }

        $listing->update($data);
        return redirect()->route('listings.show', $listing)->with('ok','Listing updated');
    }

    public function destroy(Listing $listing)
    {
        $this->authorize('delete', $listing);

        if ($listing->cover_image) Storage::disk('public')->delete($listing->cover_image);
        $listing->delete();

        return redirect()->route('listings.index')->with('ok','Listing deleted');
    }

    public function toggleHide(Listing $listing)
    {
        $this->authorize('update', $listing);

        $listing->status = $listing->status === 'hidden' ? 'active' : 'hidden';
        $listing->save();

        return back()->with('ok','Listing visibility toggled');
    }
}
