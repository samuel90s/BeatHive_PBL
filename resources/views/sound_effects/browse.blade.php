@extends('layouts.master')

@section('title', ($currentCategory->name ?? 'SFX') . ' – BeatHive')

@section('content')
<div class="container py-4" style="max-width: 1400px;">
    
    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom border-secondary border-opacity-10">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('sound_effects.index') }}" class="btn btn-circle bg-transparent border border-secondary text-secondary">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="fw-bold text-white mb-0">{{ $currentCategory->name ?? 'All Sounds' }}</h2>
        </div>
        
        {{-- Sort --}}
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle rounded-pill px-4 text-white border-opacity-25" type="button" data-bs-toggle="dropdown">
                Sort by: {{ ucfirst(request('sort', 'Popular')) }}
            </button>
            <ul class="dropdown-menu dropdown-menu-dark shadow-lg">
                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}">Popular</a></li>
                <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}">Newest</a></li>
            </ul>
        </div>
    </div>

    {{-- LIST --}}
    <div class="d-flex flex-column gap-1">
        @forelse($sounds as $sound)
            <div class="es-row">
                {{-- Play Button --}}
                <div class="es-col-play">
                    <button class="es-play-btn sound-play-button" data-audio-src="{{ $sound->preview_url }}">
                        <i class="fas fa-play ps-1"></i>
                    </button>
                </div>

                {{-- Info --}}
                <div class="es-col-info">
                    <a href="{{ route('sound_effects.show', $sound->slug) }}" class="text-decoration-none">
                        <div class="es-title">{{ $sound->title }}</div>
                        <div class="es-subtitle">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 fw-normal me-2">
                                {{ $sound->subcategory->name ?? 'SFX' }}
                            </span>
                            <span class="text-muted small">{{ gmdate("i:s", $sound->duration_seconds) }}</span>
                        </div>
                    </a>
                </div>

                {{-- Waveform --}}
                <div class="es-col-wave d-none d-md-block">
                    <div class="es-wave-mask" style="-webkit-mask-image: url('{{ $sound->waveform_url }}'); mask-image: url('{{ $sound->waveform_url }}');"></div>
                </div>

                {{-- Actions --}}
                <div class="es-col-actions">
                    <button class="btn-icon" title="Add to Cart">
                        <i class="fas fa-plus"></i>
                    </button>
                    <a href="{{ route('sound_effects.edit', $sound->slug) }}" class="btn-icon" title="Download">
                        <i class="fas fa-arrow-down"></i>
                    </a>
                    <a href="{{ route('sound_effects.show', $sound->slug) }}" class="btn-icon" title="View Details">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center py-5 border border-secondary border-opacity-10 rounded bg-dark">
                <i class="fas fa-search fa-2x text-muted mb-3 opacity-50"></i>
                <h6 class="text-muted">No sounds found.</h6>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $sounds->withQueryString()->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>
@endsection

@push('styles')
<style>
    .es-row {
        display: flex; align-items: center; background-color: var(--es-card);
        padding: 8px 16px; border-radius: 6px; border: 1px solid transparent; transition: 0.2s;
    }
    .es-row:hover { background-color: var(--es-card-hover); border-color: var(--es-border); }

    .es-col-play { width: 50px; flex-shrink: 0; }
    .es-play-btn {
        width: 40px; height: 40px; border-radius: 50%;
        background: var(--es-play); color: white; border: none;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: transform 0.2s; font-size: 1rem;
    }
    .es-play-btn:hover { transform: scale(1.1); }

    .es-col-info { flex: 1 1 30%; padding: 0 15px; overflow: hidden; }
    .es-title { color: white; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 0.95rem; }
    .es-subtitle { margin-top: 2px; display: flex; align-items: center; font-size: 0.8rem; }

    .es-col-wave { flex: 2 1 40%; height: 35px; margin: 0 20px; background: rgba(255,255,255,0.05); border-radius: 4px; overflow: hidden; }
    .es-wave-mask {
        width: 100%; height: 100%; background-color: #888;
        -webkit-mask-size: cover; mask-size: cover;
        -webkit-mask-position: center; mask-position: center;
        -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat;
    }

    .es-col-actions { display: flex; gap: 6px; justify-content: flex-end; width: 140px; }
    .btn-icon { color: var(--es-text-sub); width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; border: 1px solid transparent; background: transparent; transition: 0.2s; }
    .btn-icon:hover { color: white; background: rgba(255,255,255,0.1); }
</style>
@endpush

@push('scripts')
{{-- Global Player Script (Sama seperti sebelumnya) --}}
<script>
    const audio = new Audio();
    document.querySelectorAll('.sound-play-button').forEach(btn => {
        btn.addEventListener('click', function() {
            const src = this.dataset.audioSrc;
            const icon = this.querySelector('i');
            document.querySelectorAll('.fa-pause').forEach(i => i.classList.replace('fa-pause', 'fa-play'));
            if(audio.src !== src) {
                audio.src = src; audio.play(); icon.classList.replace('fa-play', 'fa-pause');
            } else {
                if(audio.paused) { audio.play(); icon.classList.replace('fa-play', 'fa-pause'); }
                else { audio.pause(); icon.classList.replace('fa-pause', 'fa-play'); }
            }
        });
    });
</script>
@endpush

<style>
:root {
    --es-bg: #121212;
    --es-card: #1e1e1e;
    --es-card-hover: #2a2a2a;
    --es-text-main: #ffffff;
    --es-text-sub: #a0a0a0;
    --es-accent: #ffffff; /* Putih bersih ala modern ES */
    --es-play: #FF6B00;   /* Oranye Play Button */
}
body { background: var(--es-bg); color: var(--es-text-main); font-family: 'Inter', sans-serif; }
a { text-decoration: none; color: inherit; }

/* Tombol Bulat Standar */
.btn-circle {
    width: 40px; height: 40px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,0.1); border: none; color: white;
    transition: 0.2s; cursor: pointer;
}
.btn-circle:hover { background: white; color: black; }
</style>