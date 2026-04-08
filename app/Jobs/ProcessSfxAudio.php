<?php

namespace App\Jobs;

use App\Models\SoundEffect;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessSfxAudio implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 300;

    public function __construct(
        public readonly int    $soundEffectId,
        public readonly string $storedPath,
        public readonly string $slug,
    ) {}

    public function handle(): void
    {
        $sfx = SoundEffect::find($this->soundEffectId);
        if (!$sfx) return;

        $absolute = Storage::disk('private_sfx')->path($this->storedPath);
        if (!file_exists($absolute)) {
            Log::error('ProcessSfxAudio: source file missing', ['path' => $absolute]);
            $sfx->update(['status' => 'failed']);
            return;
        }

        $datePath = date('Y/m');
        $previewDir = "sound_effects/preview/{$datePath}";
        $waveDir    = "sound_effects/waveform/{$datePath}";
        Storage::disk('public')->makeDirectory($previewDir);
        Storage::disk('public')->makeDirectory($waveDir);

        $previewRel = "{$previewDir}/{$this->slug}_preview.mp3";
        $waveRel    = "{$waveDir}/{$this->slug}_wave.png";
        $previewAbs = Storage::disk('public')->path($previewRel);
        $waveAbs    = Storage::disk('public')->path($waveRel);

        // Generate preview
        $cmdPrev = sprintf(
            'ffmpeg -y -i %s -t 30 -c:a libmp3lame -b:a 128k -ac 2 -ar 44100 %s 2>&1',
            escapeshellarg($absolute),
            escapeshellarg($previewAbs)
        );
        shell_exec($cmdPrev);

        // Generate waveform image
        $cmdWave = sprintf(
            'ffmpeg -y -i %s -filter_complex "aformat=channel_layouts=mono,showwavespic=s=1200x250" -frames:v 1 %s 2>&1',
            escapeshellarg($absolute),
            escapeshellarg($waveAbs)
        );
        shell_exec($cmdWave);

        // Metadata
        $json = shell_exec('ffprobe -v quiet -print_format json -show_format -show_streams ' . escapeshellarg($absolute));
        $meta = json_decode($json ?: '{}', true);
        $fmt  = $meta['format'] ?? [];
        $stream = collect($meta['streams'] ?? [])->first(fn($s) => $s['codec_type'] === 'audio') ?? [];

        $updates = [
            'status'           => 'pending',
            'duration_seconds' => (float) ($fmt['duration'] ?? 0),
            'size_bytes'       => (int) ($fmt['size'] ?? filesize($absolute)),
            'bitrate_kbps'     => (int) round((int) ($fmt['bit_rate'] ?? 0) / 1000),
            'sample_rate'      => (int) ($stream['sample_rate'] ?? 0),
            'channels'         => (int) ($stream['channels'] ?? 0),
            'fingerprint'      => sha1_file($absolute),
        ];

        if (file_exists($previewAbs)) {
            $updates['preview_path'] = 'storage/' . $previewRel;
        }
        if (file_exists($waveAbs)) {
            $updates['waveform_image'] = 'storage/' . $waveRel;
        }

        $sfx->update($updates);
        Log::info('ProcessSfxAudio: done', ['sfx_id' => $this->soundEffectId]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessSfxAudio job failed', [
            'sfx_id' => $this->soundEffectId,
            'error'  => $exception->getMessage(),
        ]);
        SoundEffect::find($this->soundEffectId)?->update(['status' => 'failed']);
    }
}
