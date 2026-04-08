<?php

namespace App\Http\Controllers;

use App\Models\SoundEffect;
use App\Models\SoundCategory;
use App\Models\SoundSubcategory;
use App\Models\SoundLicense;            // [BARU] Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SoundEffectController extends Controller
{
    /**
     * PUBLIC LANDING (Grid Kategori)
     */
    public function index()
    {
        $categories = SoundCategory::query()
            ->withCount('soundEffects')
            ->orderBy('name')
            ->get();

        $subGroups = SoundSubcategory::query()
            ->with('category:id,name')
            ->orderBy('name')
            ->get()
            ->groupBy('category_id');

        return view('sound_effects.index', [
            'categories' => $categories,
            'subGroups'  => $subGroups,
            'q'          => '',
        ]);
    }

    /**
     * PUBLIC BROWSE (Search & Filter)
     */
    public function browse(Request $request)
    {
        $q             = trim($request->get('q', ''));
        $categoryParam = $request->get('category');
        $subId         = $request->get('subcategory');
        $sort          = $request->get('sort', 'popular');

        $categories = SoundCategory::orderBy('name')->get();
        $subGroups  = SoundSubcategory::orderBy('name')->get()->groupBy('category_id');

        $currentCategory    = null;
        $currentSubcategory = null;

        if ($categoryParam) {
            $currentCategory = SoundCategory::where('slug', $categoryParam)
                ->orWhere('id', $categoryParam)
                ->firstOrFail();
        }

        if ($subId) {
            $currentSubcategory = SoundSubcategory::with('category')->findOrFail($subId);
            if (!$currentCategory) {
                $currentCategory = $currentSubcategory->category;
            }
        }

        $query = SoundEffect::query()
            ->where('is_active', true)
            ->where('status', 'approved')
            ->with(['category', 'subcategory', 'tags']);

        if ($currentCategory) {
            $query->where('category_id', $currentCategory->id);
        }

        if ($currentSubcategory) {
            $query->where('subcategory_id', $currentSubcategory->id);
        }

        if ($q !== '') {
            $query->where(function ($qq) use ($q) {
                $qq->where('title', 'like', "%{$q}%")
                   ->orWhereHas('tags', fn($t) => $t->where('name', 'like', "%{$q}%"));
            });
        }

        switch ($sort) {
            case 'newest': $query->orderByDesc('created_at'); break;
            case 'shortest': $query->orderBy('duration_seconds'); break;
            case 'longest': $query->orderByDesc('duration_seconds'); break;
            case 'popular': 
            default: $query->orderByDesc('created_at'); break;
        }

        $sounds = $query->paginate(20)->withQueryString();

        return view('sound_effects.browse', [
            'categories'         => $categories,
            'subGroups'          => $subGroups,
            'q'                  => $q,
            'sounds'             => $sounds,
            'currentCategory'    => $currentCategory,
            'currentSubcategory' => $currentSubcategory,
        ]);
    }

    public function show(SoundEffect $sound_effect)
    {
        if (!$sound_effect->is_active || $sound_effect->status !== 'approved') {
             abort(404);
        }
        
        $sound_effect->load(['category', 'subcategory', 'tags', 'author']);

        // [BARU] Ambil Data Lisensi untuk ditampilkan di sidebar pembelian
        $licenses = SoundLicense::orderBy('sort_order', 'asc')->get();

        $similar = SoundEffect::query()
            ->where('status', 'approved')
            ->where('is_active', true)
            ->where('id', '!=', $sound_effect->id)
            ->where('category_id', $sound_effect->category_id)
            ->limit(6)
            ->get();

        return view('sound_effects.show', [
            'sound'    => $sound_effect,
            'similar'  => $similar,
            'licenses' => $licenses, // Kirim ke view
        ]);
    }

    public function list()
    {
        $sounds = SoundEffect::where('status', 'approved')
            ->where('is_active', true)
            ->with(['author', 'category', 'subcategory', 'tags'])
            ->latest()
            ->paginate(10);

        return view('sound_effects.list', compact('sounds'));
    }

    /**
     * SECURE DOWNLOAD (Proteksi SFX)
     * Mengizinkan download jika: Admin, Owner, Subscriber, atau SUDAH BELI.
     */
    public function download(SoundEffect $sound_effect)
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login')->with('error', 'Please login to download.');

        // 1. Admin atau Creator SFX (Bebas)
        if ($user->role === 1 || $user->id === $sound_effect->creator_user_id) {
            return $this->serveDownload($sound_effect);
        }

        // 2. Cek Subscription (Entrepreneur/Professional)
        if (in_array($user->package ?? '', ['entrepreneur', 'professional'])) {
            // TODO: Cek expired date
            return $this->serveDownload($sound_effect);
        }

        // 3. [BARU] Cek Pembelian Satuan (Paid Orders)
        // Mengecek apakah user pernah membeli SFX ini secara satuan
        $hasPurchased = \App\Models\OrderItem::where('sound_effect_id', $sound_effect->id)
            ->whereHas('order', function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->where('status', 'paid'); // Status harus Paid/Success
            })
            ->exists();

        if ($hasPurchased) {
            return $this->serveDownload($sound_effect);
        }

        return back()->with('error', 'Access denied. Please subscribe or buy this sound effect.');
    }

    /**
     * Helper Private untuk mengambil file SFX dari folder aman
     */
    private function serveDownload($sfx) {
        $path = str_replace('storage/', '', $sfx->file_path);
        $filename = Str::slug($sfx->title) . '.' . $sfx->file_ext;

        // 1. Cek di Disk Private (Data Baru)
        if (Storage::disk('private_sfx')->exists($path)) {
            return Storage::disk('private_sfx')->download($path, $filename);
        }

        // 2. Fallback: Disk Public (Data Lama)
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path, $filename);
        }

        return back()->with('error', 'File source not found on server.');
    }
}