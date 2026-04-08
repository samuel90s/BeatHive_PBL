<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SoundEffect extends Model
{
    use HasFactory;

    protected $table = 'sound_effects';

    protected $fillable = [
        'title',
        'slug',
        'file_path',
        'file_ext',
        'mime_type',
        'size_bytes',
        'duration_seconds',
        'sample_rate',
        'channels',
        'bitrate_kbps',
        'bit_depth',
        'loudness_lufs',
        'peak_dbfs',
        'preview_path',
        'waveform_image',
        'fingerprint',
        'category_id',
        'subcategory_id',
        'license_type_id',
        'creator_user_id',
        'is_active',
        // 'analysis_status', // Dihapus karena kolom tidak ada di DB
        'status',           // NEW: Moderation Status (pending, approved, rejected)
        'rejection_reason', // NEW: Alasan penolakan
        'play_count',
        'download_count'
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'duration_seconds' => 'decimal:3',
        'loudness_lufs'    => 'decimal:2',
        'peak_dbfs'        => 'decimal:2',
    ];

    // === SCOPES (Mirip Track) ===

    /**
     * Scope untuk mengambil SFX yang Approved DAN Active (Tayang)
     */
    public function scopeApproved($query) {
        return $query->where('status', 'approved')->where('is_active', true);
    }

    /**
     * Scope untuk mengambil SFX yang masih Pending
     */
    public function scopePending($query) {
        return $query->where('status', 'pending');
    }

    // === ACCESSORS (URL Helpers) ===

    /**
     * Mengambil URL Preview audio
     * Panggil: $sfx->preview_url
     */
    public function getPreviewUrlAttribute() {
        if (empty($this->preview_path)) return null;
        // Mencegah double 'storage/' jika di database sudah tersimpan dengan prefix
        return asset('storage/' . str_replace('storage/', '', $this->preview_path));
    }

    /**
     * Mengambil URL Gambar Waveform
     * Panggil: $sfx->waveform_url
     */
    public function getWaveformUrlAttribute() {
        if (empty($this->waveform_image)) return null;
        return asset('storage/' . str_replace('storage/', '', $this->waveform_image));
    }

    // === RELATIONSHIPS ===

    public function category()
    {
        return $this->belongsTo(SoundCategory::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(SoundSubcategory::class, 'subcategory_id');
    }

    public function license()
    {
        return $this->belongsTo(SoundLicense::class, 'license_type_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    public function tags()
    {
        // foreignPivotKey   = sound_effect_id
        // relatedPivotKey   = tag_id
        return $this->belongsToMany(SoundTag::class, 'sound_effect_tag', 'sound_effect_id', 'tag_id');
    }

    // === HELPERS ===

    public static function generateSlug($title)
    {
        return Str::slug($title) . '-' . substr(sha1($title . now()), 0, 6);
    }
}