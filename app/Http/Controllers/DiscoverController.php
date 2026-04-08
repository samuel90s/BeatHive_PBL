<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Support\Facades\Auth;

class DiscoverController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get featured music tracks
        $tracks = Track::with('genre')
            ->where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        // Get tracks by category (using genre names as category filters)
        $soundscorings = Track::with('genre')
            ->where('is_published', true)
            ->whereHas('genre', function ($q) {
                $q->where('name', 'like', '%soundscoring%')
                  ->orWhere('name', 'like', '%cinematic%');
            })
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        $ambiences = Track::with('genre')
            ->where('is_published', true)
            ->whereHas('genre', function ($q) {
                $q->where('name', 'like', '%ambience%')
                  ->orWhere('name', 'like', '%ambient%');
            })
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        $soundscapes = Track::with('genre')
            ->where('is_published', true)
            ->whereHas('genre', function ($q) {
                $q->where('name', 'like', '%soundscape%');
            })
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        $foleys = Track::with('genre')
            ->where('is_published', true)
            ->whereHas('genre', function ($q) {
                $q->where('name', 'like', '%foley%')
                  ->orWhere('name', 'like', '%effects%');
            })
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        $soundEffects = Track::with('genre')
            ->where('is_published', true)
            ->whereHas('genre', function ($q) {
                $q->where('name', 'like', '%sfx%')
                  ->orWhere('name', 'like', '%sound effect%');
            })
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        // Get total tracks count
        $totalTracks = Track::where('is_published', true)->count();
        
        return view('discover', [
            'user' => $user,
            'tracks' => $tracks,
            'soundscorings' => $soundscorings,
            'ambiences' => $ambiences,
            'soundscapes' => $soundscapes,
            'foleys' => $foleys,
            'soundEffects' => $soundEffects,
            'totalTracks' => $totalTracks,
        ]);
    }
}