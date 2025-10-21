<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the front office home page.
     */
    public function index(): View
    {
        return view('front.pages.home');
    }
}
