<?php

namespace App\Http\Controllers;

use App\Models\Track;
use App\Models\Genre;
use App\Models\OrderItem;
use App\Models\SoundLicense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TrackController extends Controller
{
    /**
     * Public index — hanya track approved & published
     */
    public function index(Request $request)
    {
        $q       = $request->query('q');
        $genreId = $request->query('genre');
        $perPage = min((int) $request->query('per_page', 12), 48);

        $query = Track::with('genre')->approved()->latest();

        if ($q) {
            $query->where(function ($s) use ($q) {
                $s->where('title', 'like', "%$q%")
                  ->orWhere('artist', 'like', "%$q%")
                  ->orWhere('tags', 'like', "%$q%");
            });
        }

        if ($genreId) {
            $query->where('genre_id', $genreId);
        }

        $tracks = $query->paginate($perPage)->withQueryString();
        $genres = Genre::orderBy('name')->get();

        return view('tracks.index', compact('tracks', 'genres', 'q', 'genreId'));
    }

    public function show(Track $track)
    {
        $isOwnerOrAdmin = Auth::check()
            && (Auth::id() === $track->user_id || Auth::user()->role === 1);

        if (!$isOwnerOrAdmin && ($track->status !== 'approved' || !$track->is_published)) {
            abort(404);
        }

        $track->load('genre');
        $licenses = SoundLicense::orderBy('sort_order', 'asc')->get();

        return view('tracks.show', compact('track', 'licenses'));
    }

    public function search(Request $request)
    {
        $q    = $request->q ?? '';
        $data = Track::where('title', 'like', "%$q%")
            ->approved()
            ->limit(10)
            ->get(['id', 'title', 'artist']);

        return response()->json($data);
    }

    /**
     * Download aman — cek hak akses secara ketat.
     */
    public function download(Track $track)
    {
        $user = Auth::user();

        // Track harus approved & published kecuali pemilik/admin
        $isOwnerOrAdmin = $user->role === 1 || $user->id === $track->user_id;
        if (!$isOwnerOrAdmin && ($track->status !== 'approved' || !$track->is_published)) {
            abort(404);
        }

        // 1. Admin atau pemilik track — bebas download
        if ($isOwnerOrAdmin) {
            return $this->serveDownload($track);
        }

        // 2. Subscription aktif (entrepreneur / professional)
        if (
            in_array($user->package ?? '', ['entrepreneur', 'professional'], true) &&
            $user->hasActivePackage()
        ) {
            return $this->serveDownload($track);
        }

        // 3. Pembelian satuan dengan status success
        $hasPurchased = OrderItem::where('track_id', $track->id)
            ->whereHas('order', fn($q) =>
                $q->where('user_id', $user->id)->where('status', 'success')
            )
            ->exists();

        if ($hasPurchased) {
            return $this->serveDownload($track);
        }

        return back()->with('error', 'Akses ditolak. Silakan berlangganan atau beli track ini terlebih dahulu.');
    }

    /**
     * Layani file dari disk private — aman dari akses langsung browser.
     */
    private function serveDownload(Track $track)
    {
        if (empty($track->bundle_path)) {
            return back()->with('error', 'File tidak ditemukan di server.');
        }

        $ext      = pathinfo($track->bundle_path, PATHINFO_EXTENSION);
        $filename = Str::slug($track->title) . '.' . $ext;

        // Coba disk private_tracks dulu (data baru)
        if (Storage::disk('private_tracks')->exists($track->bundle_path)) {
            Log::info('Track downloaded', ['track_id' => $track->id, 'user_id' => Auth::id()]);
            return Storage::disk('private_tracks')->download($track->bundle_path, $filename);
        }

        // Fallback: disk public (data lama sebelum migrasi)
        $publicPath = ltrim(str_replace('storage/', '', $track->bundle_path), '/');
        if (Storage::disk('public')->exists($publicPath)) {
            Log::info('Track downloaded (public fallback)', ['track_id' => $track->id, 'user_id' => Auth::id()]);
            return Storage::disk('public')->download($publicPath, $filename);
        }

        Log::error('Track file missing', ['track_id' => $track->id, 'bundle_path' => $track->bundle_path]);
        return back()->with('error', 'File tidak ditemukan di server. Hubungi admin.');
    }

    public function bulkImport()
    {
        return view('tracks.bulk');
    }

    public function bulkImportStore()
    {
        return back()->with('info', 'Fitur bulk import belum tersedia.');
    }
}
