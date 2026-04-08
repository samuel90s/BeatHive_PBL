@extends('layouts.master')
@section('title', 'Manage My Tracks')

@section('content')
<div class="container content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>My Tracks</h3>
        <a href="{{ route('tracks.create') }}" class="btn btn-primary"><i class="bi bi-upload"></i> Upload Track</a>
    </div>

    <div class="card border-0 shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Track Info</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tracks as $track)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $track->cover_url }}" width="50" class="rounded">
                            <div>
                                <div class="fw-bold">{{ $track->title }}</div>
                                <div class="small text-muted">{{ $track->artist }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($track->status == 'approved')
                            <span class="badge bg-success">Live</span>
                        @elseif($track->status == 'pending')
                            <span class="badge bg-warning text-dark">Under Review</span>
                        @elseif($track->status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                            @if($track->rejection_reason)
                                <div class="text-danger small mt-1" style="max-width: 250px;">
                                    <strong>Reason:</strong> {{ $track->rejection_reason }}
                                </div>
                            @endif
                        @endif
                    </td>
                    <td>{{ $track->created_at->format('d M Y') }}</td>
                    <td class="text-end pe-4">
                        <a href="{{ route('tracks.edit', $track->slug) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('tracks.destroy', $track->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-4">You haven't uploaded any tracks yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-3">{{ $tracks->links() }}</div>
</div>
@endsection