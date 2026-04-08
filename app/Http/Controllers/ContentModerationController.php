<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Track;
use App\Models\SoundEffect;

class ContentModerationController extends Controller
{
    public function index()
    {
        $pendingTracks = Track::where('status', 'pending')->with('user', 'genre')->latest()->get();
        $pendingSfx = SoundEffect::where('status', 'pending')->with('author', 'category')->latest()->get();

        // View langsung di folder admin/moderation.blade.php
        return view('admin.moderation', compact('pendingTracks', 'pendingSfx'));
    }

    public function approve(Request $request, $type, $id)
    {
        if ($type === 'track') {
            // Approve Track: Set approved DAN publish
            Track::findOrFail($id)->update([
                'status' => 'approved',
                'rejection_reason' => null,
                'is_published' => true 
            ]);
        } else {
            // Approve SFX: Set approved DAN activate (PENTING AGAR MUNCUL)
            SoundEffect::findOrFail($id)->update([
                'status' => 'approved',
                'rejection_reason' => null,
                'is_active' => true 
            ]);
        }
        return back()->with('success', 'Approved & Published successfully.');
    }

    public function reject(Request $request, $type, $id)
    {
        $request->validate(['reason' => 'required']);
        
        if ($type === 'track') {
            // Reject Track: Set rejected DAN unpublish
            Track::findOrFail($id)->update([
                'status' => 'rejected',
                'rejection_reason' => $request->reason,
                'is_published' => false
            ]);
        } else {
            // Reject SFX: Set rejected DAN deactivate
            SoundEffect::findOrFail($id)->update([
                'status' => 'rejected',
                'rejection_reason' => $request->reason,
                'is_active' => false
            ]);
        }
        return back()->with('success', 'Rejected successfully.');
    }
}