@extends('layouts.master')
@section('title', 'Library - Tracks')

@section('content')
<div class="container content-wrapper">
    {{-- Header Pencarian --}}
    <div class="text-center py-5">
        <h1 class="fw-bold mb-3">Royalty Free Music</h1>
        <form action="{{ route('tracks.index') }}" method="GET" class="d-flex justify-content-center gap-2">
            <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control w-50" placeholder="Search tracks...">
            <select name="genre" class="form-select w-auto">
                <option value="">All Genres</option>
                @foreach($genres as $g)
                    <option value="{{ $g->id }}" {{ isset($genreId) && $genreId == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Search</button>
        </form>
    </div>

    {{-- Grid Tracks --}}
    <div class="row g-4">
        @forelse($tracks as $track)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="position-relative">
                    <img src="{{ $track->cover_url }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    {{-- Play Button Overlay --}}
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <a href="{{ route('tracks.show', $track->slug) }}" class="btn btn-primary rounded-circle btn-lg shadow">
                            <i class="bi bi-play-fill"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title text-truncate">{{ $track->title }}</h5>
                    <p class="card-text text-muted small">{{ $track->artist }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-light text-dark border">{{ $track->genre->name }}</span>
                        <small>{{ gmdate("i:s", $track->duration_seconds) }}</small>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pt-0">
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $track->id }}">
                        <input type="hidden" name="item_type" value="track">
                        <input type="hidden" name="license_id" value="1"> {{-- Default license, bisa diubah --}}
                        <button class="btn btn-outline-warning w-100 btn-sm">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">No tracks found.</div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $tracks->links() }}
    </div>
</div>
@endsection