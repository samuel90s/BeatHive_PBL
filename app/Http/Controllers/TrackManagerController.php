<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessTrackAudio;
use App\Models\Track;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TrackManagerController extends Controller
{
    public function index()
    {
        $user   = Auth::user();
        $query  = Track::with('genre')->latest();

        // Author hanya lihat track miliknya sendiri
        if ($user->role !== 1) {
            $query->where('user_id', $user->id);
        }

        $tracks = $query->paginate(10);
        $genres = Genre::orderBy('name')->get();

        return view('tracks.manage', compact('tracks', 'genres'));
    }

    public function create()
    {
        $genres = Genre::orderBy('name')->get();
        return view('tracks.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'artist'      => 'required|string|max:255',
            'genre_id'    => 'required|exists:genres,id',
            'bundle_file' => 'required|mimes:wav,mp3,ogg,flac,aiff|max:51200',
            'cover_path'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'bpm'         => 'nullable|integer|min:1|max:999',
        ]);

        DB::beginTransaction();
        try {
            $slug     = Str::slug($request->title) . '-' . Str::random(6);
            $datePath = date('Y/m');

            // Simpan file asli ke private disk
            $file       = $request->file('bundle_file');
            $ext        = $file->getClientOriginalExtension();
            $bundlePath = Storage::disk('private_tracks')->putFileAs(
                $datePath,
                $file,
                "{$slug}.{$ext}"
            );

            // Cover art (opsional)
            $coverPath = null;
            if ($request->hasFile('cover_path')) {
                $coverDir = "tracks/covers/{$datePath}";
                Storage::disk('public')->makeDirectory($coverDir);
                $coverPath = $request->file('cover_path')->store($coverDir, 'public');
            }

            $track = Track::create([
                'user_id'      => Auth::id(),
                'status'       => 'processing', // akan berubah ke pending setelah job selesai
                'genre_id'     => $request->genre_id,
                'title'        => $request->title,
                'slug'         => $slug,
                'artist'       => $request->artist,
                'bpm'          => $request->bpm,
                'musical_key'  => $request->musical_key,
                'mood'         => $request->mood,
                'tags'         => $request->tags,
                'description'  => $request->description,
                'is_published' => false, // akan diset true setelah moderasi approve
                'bundle_path'  => $bundlePath,
                'preview_path' => null,
                'cover_path'   => $coverPath,
                'release_date' => now(),
            ]);

            DB::commit();

            // Dispatch job ffmpeg ke queue (tidak blocking)
            ProcessTrackAudio::dispatch($track->id, $bundlePath, $slug);

            return redirect()->route('tracks.manage')
                ->with('success', 'Track sedang diproses. Akan muncul setelah preview berhasil dibuat dan disetujui admin.');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('TrackManager store error: ' . $e->getMessage(), ['user_id' => Auth::id()]);
            return back()->withInput()
                ->with('error', 'Gagal mengupload track. Silakan coba lagi.');
        }
    }

    public function edit(Track $track)
    {
        $this->authorizeTrack($track);
        $genres = Genre::orderBy('name')->get();
        return view('tracks.edit', compact('track', 'genres'));
    }

    public function update(Request $request, Track $track)
    {
        $this->authorizeTrack($track);

        $request->validate([
            'title'       => 'required|string|max:255',
            'artist'      => 'required|string|max:255',
            'genre_id'    => 'required|exists:genres,id',
            'bundle_file' => 'nullable|mimes:wav,mp3,ogg,flac,aiff|max:51200',
            'cover_path'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'bpm'         => 'nullable|integer|min:1|max:999',
        ]);

        $data = $request->only([
            'title', 'artist', 'genre_id', 'bpm',
            'musical_key', 'mood', 'tags', 'description',
        ]);

        DB::beginTransaction();
        try {
            // Ganti file audio jika ada upload baru
            if ($request->hasFile('bundle_file')) {
                // Hapus file lama
                if ($track->bundle_path && Storage::disk('private_tracks')->exists($track->bundle_path)) {
                    Storage::disk('private_tracks')->delete($track->bundle_path);
                }
                if ($track->preview_path) {
                    Storage::disk('public')->delete($track->preview_path);
                }

                $datePath   = date('Y/m');
                $file       = $request->file('bundle_file');
                $ext        = $file->getClientOriginalExtension();
                $newSlug    = $track->slug . '-v' . time();
                $bundlePath = Storage::disk('private_tracks')->putFileAs(
                    $datePath,
                    $file,
                    "{$newSlug}.{$ext}"
                );

                $data['bundle_path']  = $bundlePath;
                $data['preview_path'] = null;
                $data['status']       = 'processing';
                $data['is_published'] = false;

                $track->update($data);
                DB::commit();

                ProcessTrackAudio::dispatch($track->id, $bundlePath, $track->slug);

                return redirect()->route('tracks.manage')
                    ->with('success', 'Track diupdate dan sedang diproses ulang.');
            }

            // Ganti cover jika ada
            if ($request->hasFile('cover_path')) {
                if ($track->cover_path) {
                    Storage::disk('public')->delete($track->cover_path);
                }
                $coverDir  = 'tracks/covers/' . date('Y/m');
                Storage::disk('public')->makeDirectory($coverDir);
                $data['cover_path'] = $request->file('cover_path')->store($coverDir, 'public');
            }

            $track->update($data);
            DB::commit();

            return redirect()->route('tracks.manage')
                ->with('success', 'Track berhasil diupdate.');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('TrackManager update error: ' . $e->getMessage(), ['track_id' => $track->id]);
            return back()->withInput()
                ->with('error', 'Gagal mengupdate track. Silakan coba lagi.');
        }
    }

    public function destroy(Track $track)
    {
        $this->authorizeTrack($track);

        if ($track->bundle_path && Storage::disk('private_tracks')->exists($track->bundle_path)) {
            Storage::disk('private_tracks')->delete($track->bundle_path);
        }
        if ($track->preview_path) {
            Storage::disk('public')->delete($track->preview_path);
        }
        if ($track->cover_path) {
            Storage::disk('public')->delete($track->cover_path);
        }

        $track->delete();

        return redirect()->route('tracks.manage')
            ->with('success', 'Track berhasil dihapus.');
    }

    public function publish(Track $track)
    {
        $this->authorizeTrack($track);

        // Hanya bisa publish jika track sudah approved
        if ($track->status !== 'approved' && Auth::user()->role !== 1) {
            if (request()->wantsJson()) {
                return response()->json(['error' => 'Track belum disetujui admin.'], 403);
            }
            return back()->with('error', 'Track belum disetujui admin, tidak bisa dipublish.');
        }

        $track->is_published = !$track->is_published;
        $track->save();

        if (request()->wantsJson()) {
            return response()->json([
                'success'      => true,
                'is_published' => (bool) $track->is_published,
            ]);
        }

        return back()->with('success', 'Status publikasi berhasil diubah.');
    }

    /**
     * Pastikan hanya pemilik atau admin yang boleh akses.
     */
    private function authorizeTrack(Track $track): void
    {
        if (Auth::id() !== $track->user_id && Auth::user()->role !== 1) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses track ini.');
        }
    }
}
