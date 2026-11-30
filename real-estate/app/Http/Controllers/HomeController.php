<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public home page.
     */
    public function index(): View
    {
        $totalProperties = Property::count();

        return view('home', compact('totalProperties'));
    }
}
