<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display a listing of blog posts.
     */
    public function index(): View
    {
        // Static content for now - will be dynamic later
        return view('front.blog.index');
    }

    /**
     * Display the specified blog post.
     */
    public function show(string $slug): View
    {
        // Static content for now - will be dynamic later
        return view('front.blog.show', compact('slug'));
    }
}
