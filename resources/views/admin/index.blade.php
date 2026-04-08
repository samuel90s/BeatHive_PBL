@extends('layouts.master')
@section('title', 'Content Moderation')

@section('content')
<div class="container content-wrapper">
    <h3 class="mb-4">Content Moderation</h3>

    {{-- Tabs Navigation --}}
    <ul class="nav nav-tabs mb-3" id="modTab" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tracks">Pending Tracks</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#sfx">Pending SFX</button></li>
    </ul>

    <div class="tab-content">
        {{-- TRACKS --}}
        <div class="tab-pane fade show active" id="tracks">
            @forelse($pendingTracks as $track)
            <div class="card mb-3 border-warning border-start border-5">
                <div class="card-body d-flex align-items-center gap-3">
                    <img src="{{ $track->cover_url }}" width="60" class="rounded">
                    <div class="flex-grow-1">
                        <h5 class="mb-1">{{ $track->title }} <span class="badge bg-secondary">{{ $track->genre->name }}</span></h5>
                        <p class="mb-1 text-muted small">Uploaded by: <strong>{{ $track->user->name }}</strong></p>
                        <audio controls src="{{ $track->preview_url }}" style="height: 30px;"></audio>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        {{-- Approve --}}
                        <form action="{{ route('admin.moderation.approve', ['track', $track->id]) }}" method="POST">
                            @csrf <button class="btn btn-success btn-sm w-100">Approve</button>
                        </form>
                        {{-- Reject --}}
                        <button class="btn btn-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $track->id }}">Reject</button>
                    </div>
                </div>
            </div>

            {{-- Modal Reject --}}
            <div class="modal fade" id="rejectModal{{ $track->id }}">
                <div class="modal-dialog">
                    <form action="{{ route('admin.moderation.reject', ['track', $track->id]) }}" method="POST" class="modal-content">
                        @csrf
                        <div class="modal-header"><h5 class="modal-title">Reason for Rejection</h5></div>
                        <div class="modal-body">
                            <textarea name="reason" class="form-control" required></textarea>
                        </div>
                        <div class="modal-footer"><button class="btn btn-danger">Reject</button></div>
                    </form>
                </div>
            </div>
            @empty
            <div class="alert alert-success">No pending tracks. Good job!</div>
            @endforelse
        </div>

        {{-- SFX --}}
        <div class="tab-pane fade" id="sfx">
            <div class="alert alert-info">Same logic as tracks...</div>
        </div>
    </div>
</div>
@endsection