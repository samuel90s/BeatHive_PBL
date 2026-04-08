@extends('layouts.master')
@section('title', 'Moderation')

@section('content')
<div class="container py-4">
    <h3>Content Moderation</h3>
    
    {{-- Tabs Nav --}}
    <ul class="nav nav-tabs mb-3" id="modTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tracks">
                Tracks <span class="badge bg-secondary">{{ $pendingTracks->count() }}</span>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#sfx">
                SFX <span class="badge bg-secondary">{{ $pendingSfx->count() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content">
        
        {{-- TAB 1: TRACKS --}}
        <div class="tab-pane fade show active" id="tracks">
            @forelse($pendingTracks as $track)
            <div class="card mb-3 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        {{-- Cover Image (Optional) --}}
                        @if($track->cover_path)
                            <img src="{{ asset('storage/' . str_replace('storage/', '', $track->cover_path)) }}" 
                                 alt="Cover" style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-music-note-beamed text-muted"></i>
                            </div>
                        @endif

                        <div>
                            <h5 class="mb-1">{{ $track->title }}</h5>
                            <small class="text-muted">
                                by <strong>{{ $track->user->name ?? 'Unknown' }}</strong> &bull; 
                                {{ $track->genre->name ?? 'No Genre' }} &bull; 
                                {{ gmdate("i:s", $track->duration_seconds) }}
                            </small>
                            <div class="mt-1">
                                {{-- Player Track --}}
                                <audio controls src="{{ asset('storage/' . str_replace('storage/', '', $track->preview_path)) }}" style="height:30px; width: 250px;"></audio>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.moderation.approve', ['track', $track->id]) }}" method="POST">
                            @csrf
                            <button class="btn btn-success btn-sm" title="Approve">
                                <i class="bi bi-check-lg"></i> Approve
                            </button>
                        </form>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejTrack{{ $track->id }}" title="Reject">
                            <i class="bi bi-x-lg"></i> Reject
                        </button>
                    </div>
                </div>
            </div>

            {{-- Modal Reject Track --}}
            <div class="modal fade" id="rejTrack{{ $track->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <form action="{{ route('admin.moderation.reject', ['track', $track->id]) }}" method="POST" class="modal-content">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Reject Track: {{ $track->title }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Reason for rejection:</label>
                            <textarea name="reason" class="form-control" rows="3" placeholder="e.g. Copyright violation, bad audio quality..." required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Confirm Reject</button>
                        </div>
                    </form>
                </div>
            </div>
            @empty
                <div class="alert alert-light text-center">No pending tracks found.</div>
            @endforelse
        </div>

        {{-- TAB 2: SOUND EFFECTS (SFX) --}}
        <div class="tab-pane fade" id="sfx">
            @forelse($pendingSfx as $sfx)
            <div class="card mb-3 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        {{-- Icon SFX --}}
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-soundwave text-primary fs-4"></i>
                        </div>

                        <div>
                            <h5 class="mb-1">{{ $sfx->title }}</h5>
                            <small class="text-muted">
                                by <strong>{{ $sfx->author->name ?? 'Unknown' }}</strong> &bull; 
                                {{ $sfx->category->name ?? 'Uncategorized' }} &bull;
                                {{ number_format($sfx->duration_seconds, 1) }}s
                            </small>
                            <div class="mt-1">
                                {{-- Player SFX --}}
                                {{-- Menggunakan helper asset() agar link storage benar --}}
                                <audio controls src="{{ asset($sfx->preview_path) }}" style="height:30px; width: 250px;"></audio>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        {{-- Approve Form --}}
                        <form action="{{ route('admin.moderation.approve', ['sfx', $sfx->id]) }}" method="POST">
                            @csrf
                            <button class="btn btn-success btn-sm" title="Approve">
                                <i class="bi bi-check-lg"></i> Approve
                            </button>
                        </form>
                        
                        {{-- Reject Button (Trigger Modal) --}}
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejSfx{{ $sfx->id }}" title="Reject">
                            <i class="bi bi-x-lg"></i> Reject
                        </button>
                    </div>
                </div>
            </div>

            {{-- Modal Reject SFX --}}
            <div class="modal fade" id="rejSfx{{ $sfx->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <form action="{{ route('admin.moderation.reject', ['sfx', $sfx->id]) }}" method="POST" class="modal-content">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Reject SFX: {{ $sfx->title }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Reason for rejection:</label>
                            <textarea name="reason" class="form-control" rows="3" placeholder="e.g. Noise, low volume..." required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Confirm Reject</button>
                        </div>
                    </form>
                </div>
            </div>
            @empty
                <div class="alert alert-light text-center">No pending Sound Effects found.</div>
            @endforelse
        </div>

    </div>
</div>
@endsection