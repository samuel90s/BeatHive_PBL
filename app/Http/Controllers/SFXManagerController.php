<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessSfxAudio;
use App\Models\SoundEffect;
use App\Models\SoundCategory;
use App\Models\SoundSubcategory;
use App\Models\SoundTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SFXManagerController extends Controller
{
    public function index()
    {
        $user  = Auth::user();
        $query = SoundEffect::latest();

        if ($user->role !== 1) {
            $query->where('creator_user_id', $user->id);
        }

        $sounds = $query->paginate(10);
        return view('sound_effects.manage', compact('sounds'));
    }

    public function create()
    {
        $categories    = SoundCategory::orderBy('name')->get();
        $subcategories = SoundSubcategory::orderBy('name')->get();
        $tags          = SoundTag::orderBy('name')->get();
        return view('sound_effects.create', compact('categories', 'subcategories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'file'           => 'required|mimes:wav,mp3,ogg,flac,aiff|max:51200',
            'category_id'    => 'nullable|exists:sound_categories,id',
            'subcategory_id' => 'nullable|exists:sound_subcategories,id',
            'tags'           => 'nullable|array',
            'tags.*'         => 'exists:sound_tags,id',
        ]);

        // Validasi subcategory sesuai category
        if ($request->filled('subcategory_id') && $request->filled('category_id')) {
            $sub = SoundSubcategory::where('id', $request->subcategory_id)
                ->where('category_id', $request->category_id)
                ->first();
            if (!$sub) {
                return back()->withErrors(['subcategory_id' => 'Subcategory tidak sesuai dengan category yang dipilih.'])->withInput();
            }
        }

        try {
            $file       = $request->file('file');
            $ext        = strtolower($file->getClientOriginalExtension());
            $slug       = SoundEffect::generateSlug($request->title);
            $datePath   = date('Y/m');

            // Simpan file asli ke private disk
            $storedPath = Storage::disk('private_sfx')->putFileAs($datePath, $file, "{$slug}.{$ext}");

            $soundEffect = SoundEffect::create([
                'title'           => $request->title,
                'slug'            => $slug,
                'file_path'       => $storedPath,
                'file_ext'        => $ext,
                'mime_type'       => $file->getMimeType(),
                'size_bytes'      => $file->getSize(),
                'category_id'     => $request->category_id,
                'subcategory_id'  => $request->subcategory_id,
                'creator_user_id' => Auth::id(),
                'status'          => 'processing',
                'is_active'       => false,
            ]);

            if ($request->filled('tags')) {
                $soundEffect->tags()->sync($request->tags);
            }

            // Dispatch job — tidak blocking
            ProcessSfxAudio::dispatch($soundEffect->id, $storedPath, $slug);

            return redirect()->route('sound_effects.manage')
                ->with('success', 'Sound Effect sedang diproses. Akan muncul setelah preview selesai dibuat dan disetujui admin.');

        } catch (\Throwable $e) {
            Log::error('SFXManager store error: ' . $e->getMessage(), ['user_id' => Auth::id()]);
            return back()->withInput()
                ->with('error', 'Gagal mengupload Sound Effect. Silakan coba lagi.');
        }
    }

    public function edit(SoundEffect $sound_effect)
    {
        $this->authorizeAccess($sound_effect);
        $categories    = SoundCategory::orderBy('name')->get();
        $subcategories = SoundSubcategory::orderBy('name')->get();
        $tags          = SoundTag::orderBy('name')->get();
        return view('sound_effects.edit', compact('sound_effect', 'categories', 'subcategories', 'tags'));
    }

    public function update(Request $request, SoundEffect $sound_effect)
    {
        $this->authorizeAccess($sound_effect);

        $request->validate([
            'title'          => 'required|string|max:255',
            'category_id'    => 'nullable|exists:sound_categories,id',
            'subcategory_id' => 'nullable|exists:sound_subcategories,id',
            'is_active'      => 'boolean',
            'tags'           => 'nullable|array',
            'tags.*'         => 'exists:sound_tags,id',
        ]);

        try {
            $sound_effect->update([
                'title'          => $request->title,
                'category_id'    => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'is_active'      => $request->boolean('is_active'),
            ]);

            if ($request->filled('tags')) {
                $sound_effect->tags()->sync($request->tags);
            } else {
                $sound_effect->tags()->sync([]);
            }

            return redirect()->route('sound_effects.manage')
                ->with('success', 'Sound Effect berhasil diupdate.');
        } catch (\Throwable $e) {
            Log::error('SFXManager update error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Gagal mengupdate Sound Effect. Silakan coba lagi.');
        }
    }

    public function destroy(SoundEffect $sound_effect)
    {
        $this->authorizeAccess($sound_effect);

        try {
            if ($sound_effect->file_path && Storage::disk('private_sfx')->exists($sound_effect->file_path)) {
                Storage::disk('private_sfx')->delete($sound_effect->file_path);
            }

            foreach (['preview_path', 'waveform_image'] as $field) {
                if ($sound_effect->$field) {
                    $path = ltrim(str_replace('storage/', '', $sound_effect->$field), '/');
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
            }

            $sound_effect->delete();
            return redirect()->route('sound_effects.manage')->with('success', 'Sound Effect berhasil dihapus.');

        } catch (\Throwable $e) {
            Log::error('SFXManager destroy error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus Sound Effect. Silakan coba lagi.');
        }
    }

    private function authorizeAccess(SoundEffect $soundEffect): void
    {
        if (Auth::id() !== $soundEffect->creator_user_id && Auth::user()->role !== 1) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses Sound Effect ini.');
        }
    }
}
