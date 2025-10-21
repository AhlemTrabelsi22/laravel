<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with(['user','category'])
            ->when($request->q, fn($q,$s) => $q->where('title','like',"%$s%"))
            ->when($request->type, fn($q,$t) => $q->where('type',$t))
            ->when($request->status, fn($q,$st) => $q->where('status',$st))
            ->when($request->category_id, fn($q,$cid) => $q->where('category_id',$cid))
            ->orderByDesc('created_at');

        $listings   = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.listings.index', compact('listings','categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $users      = User::select('id','name')->orderBy('name')->get();

        return view('admin.listings.create', compact('categories','users'));
    }

    public function store(Request $request)
    {
        // Set condition to 'poor' for repair type BEFORE validation
        if ($request->input('type') === 'repair') {
            $request->merge(['condition' => 'poor']);
        }

        $data = $request->validate([
            'user_id'     => ['required','exists:users,id'],
            'title'       => ['required','string','min:5','max:80'],
            'description' => ['required','string','min:20','max:2000'],
            'type'        => ['required','in:sell,free,repair'],
            'condition'   => ['required','in:like_new,good,poor'],
            'category_id' => ['required','exists:categories,id'],
            'price'       => ['nullable','numeric','min:0'],
            'city'        => ['required','string','min:2','max:60'],
            'status'      => ['required','in:active,reserved,completed,hidden,canceled'],
            'cover'       => ['nullable','image','mimes:jpeg,jpg,png,webp','max:10240'],
        ]);

        // Handle type-specific data
        if ($data['type'] === 'repair') {
            $data['price'] = null;
        } elseif ($data['type'] === 'free') {
            $data['price'] = null;
        }

        // Handle file upload
        if ($request->hasFile('cover')) {
            $data['cover_image'] = $request->file('cover')->store('listings', 'public');
        }

        // Remove 'cover' from data as it's not a database column
        unset($data['cover']);

        Listing::create($data);

        return redirect()->route('admin.listings.index')->with('ok','Listing created');
    }

    public function edit(Listing $listing)
    {
        $categories = Category::orderBy('name')->get();
        $users      = User::select('id','name')->orderBy('name')->get();

        return view('admin.listings.edit', compact('listing','categories','users'));
    }

    public function update(Request $request, Listing $listing)
    {
        // Set condition to 'poor' for repair type BEFORE validation
        if ($request->input('type') === 'repair') {
            $request->merge(['condition' => 'poor']);
        }

        $data = $request->validate([
            'user_id'     => ['required','exists:users,id'],
            'title'       => ['required','string','min:5','max:80'],
            'description' => ['required','string','min:20','max:2000'],
            'type'        => ['required','in:sell,free,repair'],
            'condition'   => ['required','in:like_new,good,poor'],
            'category_id' => ['required','exists:categories,id'],
            'price'       => ['nullable','numeric','min:0'],
            'city'        => ['required','string','min:2','max:60'],
            'status'      => ['required','in:active,reserved,completed,hidden,canceled'],
            'cover'       => ['nullable','image','mimes:jpeg,jpg,png,webp','max:10240'],
        ]);

        // Handle type-specific data
        if ($data['type'] === 'repair') {
            $data['price'] = null;
        } elseif ($data['type'] === 'free') {
            $data['price'] = null;
        }

        // Handle file upload
        if ($request->hasFile('cover')) {
            // Delete old image if exists
            if ($listing->cover_image && Storage::disk('public')->exists($listing->cover_image)) {
                Storage::disk('public')->delete($listing->cover_image);
            }
            $data['cover_image'] = $request->file('cover')->store('listings', 'public');
        }

        // Remove 'cover' from data as it's not a database column
        unset($data['cover']);

        $listing->update($data);

        return redirect()->route('admin.listings.index')->with('ok','Listing updated');
    }

    public function destroy(Listing $listing)
    {
        $listing->delete();
        return redirect()->route('admin.listings.index')->with('ok','Listing deleted');
    }

    // Matches route('admin.listings.toggle', $listing)
    public function toggle(Listing $listing)
    {
        $listing->status = $listing->status === 'hidden' ? 'active' : 'hidden';
        $listing->save();

        return back()->with('ok','Listing visibility toggled');
    }
}
