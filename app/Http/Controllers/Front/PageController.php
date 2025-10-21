<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the about page.
     */
    public function about(): View
    {
        return view('front.pages.about');
    }

    /**
     * Display the contact page.
     */
    public function contact(): View
    {
        return view('front.pages.contact');
    }

    /**
     * Handle contact form submission.
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // TODO: Send email or store in database
        
        return back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }

    /**
     * Display the pricing page.
     */
    public function pricing(): View
    {
        return view('front.pages.pricing');
    }
}
