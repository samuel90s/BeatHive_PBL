<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Track; // Make sure to import your Track model

class HomeController extends Controller
{
    public function index()
    {
        // Fetch the latest tracks (adjust the query as needed for your app)
        // We use take(4) or take(8) depending on how many you want to show on the landing page
        $tracks = Track::latest()->take(8)->get(); 

        // Pass the $tracks variable to the index view
        return view('index', compact('tracks'));
    }
}