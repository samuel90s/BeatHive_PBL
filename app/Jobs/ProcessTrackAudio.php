<?php

namespace App\Jobs;

use App\Models\Track;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessTrackAudio implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 300; // 5 menit max per job

    public function __construct(
        public readonly int    $trackId,
        public readonly string $bundlePath,
        public readonly string $slug,
    ) {}

    public function handle(): void
    {
        $track = Track::find($this->trackId);
        if (!$track) {
            Log::warning('ProcessTrackAudio: track not found', ['track_id' => $this->trackId]);
            return;
        }

        $absolutePath = Storage::disk('private_tracks')->path($this->bundlePath);

        if (!file_exists($absolutePath)) {
            Log::error('ProcessTrackAudio: source file missing', ['path' => $absolutePath]);
            $track->update(['status' => 'failed']);
            return;
        }

        $datePath    = date('Y/m');
        $previewDir  = "tracks/previews/{$datePath}";
        $previewRel  = "{$previewDir}/{$this->slug}_preview.mp3";
        $previewAbs  = Storage::disk('public')->path($previewRel);

        Storage::disk('public')->makeDirectory($previewDir);

        // Generate preview 30 detik, 128kbps
        $cmd = sprintf(
            'ffmpeg -y -i %s -t 30 -c:a libmp3lame -b:a 128k -ac 2 -ar 44100 %s 2>&1',
            escapeshellarg($absolutePath),
            escapeshellarg($previewAbs)
        );

        $output = shell_exec($cmd);
        if (!file_exists($previewAbs)) {
            Log::error('ProcessTrackAudio: ffmpeg failed', [
                'track_id' => $this->trackId,
                'output'   => $output,
            ]);
            $track->update(['status' => 'failed']);
            return;
        }

        // Analisis metadata
        $jsonMeta = shell_exec(
            'ffprobe -v quiet -print_format json -show_format ' . escapeshellarg($absolutePath)
        );
        $metaData  = json_decode($jsonMeta ?: '{}', true);
        $duration  = (float) ($metaData['format']['duration'] ?? 0);
        $tags      = $metaData['format']['tags'] ?? [];
        $detectedBpm = $tags['TBPM'] ?? $tags['bpm'] ?? null;
        $detectedKey = $tags['TKEY'] ?? $tags['initial_key'] ?? $tags['key'] ?? null;

        $track->update([
            'preview_path'     => $previewRel,
            'duration_seconds' => $duration,
            'bpm'              => $track->bpm ?: ((int) $detectedBpm ?: null),
            'musical_key'      => $track->musical_key ?: $detectedKey,
            'status'           => 'pending', // siap untuk moderasi
        ]);

        Log::info('ProcessTrackAudio: done', ['track_id' => $this->trackId]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessTrackAudio job failed', [
            'track_id' => $this->trackId,
            'error'    => $exception->getMessage(),
        ]);

        $track = Track::find($this->trackId);
        $track?->update(['status' => 'failed']);
    }
}
