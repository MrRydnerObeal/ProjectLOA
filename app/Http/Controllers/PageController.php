<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the Lyceum of Alabang school homepage.
     */
    public function home(): View
    {
        return view('pages.home');
    }
}
