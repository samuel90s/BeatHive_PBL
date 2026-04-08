@extends('layouts.master')

@section('title', $sound->title . ' – BeatHive')

@section('content')
<div class="container py-5" style="max-width: 900px;">
    
    {{-- Breadcrumb --}}
    <nav class="mb-4 d-flex align-items-center text-muted small fw-medium">
        <a href="{{ route('sound_effects.index') }}" class="text-reset">SFX</a>
        <i class="fas fa-chevron-right mx-2" style="font-size: 0.6rem;"></i>
        <a href="{{ route('sound_effects.browse', ['category' => $sound->category->slug]) }}" class="text-reset">{{ $sound->category->name }}</a>
        <i class="fas fa-chevron-right mx-2" style="font-size: 0.6rem;"></i>
        <span class="text-white">{{ $sound->title }}</span>
    </nav>

    {{-- DETAIL PLAYER BOX --}}
    <div class="bg-dark border border-secondary border-opacity-10 rounded-4 p-5 mb-5 shadow-lg position-relative overflow-hidden">
        
        {{-- Title --}}
        <div class="mb-4 position-relative z-1">
            <span class="badge bg-white text-dark mb-2 fw-bold px-3 py-2 rounded-pill">Sound Effect</span>
            <h1 class="display-4 fw-bold text-white mb-0">{{ $sound->title }}</h1>
        </div>

        {{-- Main Player --}}
        <div class="d-flex align-items-center gap-4 position-relative z-1">
            <button id="bh-detail-play" class="es-big-play" data-audio-src="{{ $sound->preview_url }}">
                <i class="fas fa-play ps-1"></i>
            </button>

            <div class="flex-grow-1 position-relative rounded-3 overflow-hidden" style="height: 120px; background: rgba(0,0,0,0.3);" id="bh-big-waveform">
                {{-- Static BG --}}
                <div class="w-100 h-100" style="background-image: url('{{ $sound->waveform_url }}'); background-size: cover; background-position: center; filter: invert(1); opacity: 0.3;"></div>
                {{-- Progress Overlay --}}
                <div id="bh-waveform-progress" style="position: absolute; top: 0; left: 0; height: 100%; width: 0%; background-image: url('{{ $sound->waveform_url }}'); background-size: cover; background-position: center; filter: invert(1) sepia(1) saturate(5) hue-rotate(320deg); border-right: 2px solid white; transition: width 0.1s linear;"></div>
            </div>
        </div>

        {{-- ACTIONS ROW (Clean) --}}
        <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top border-secondary border-opacity-10 position-relative z-1">
            
            {{-- Metadata --}}
            <div class="d-flex gap-4 text-muted small fw-bold text-uppercase ls-1">
                <span><i class="far fa-clock me-2"></i>{{ gmdate("i:s", $sound->duration_seconds) }}</span>
                <span><i class="fas fa-wave-square me-2"></i>{{ $sound->sample_rate }} Hz</span>
                <span><i class="far fa-file-audio me-2"></i>{{ strtoupper($sound->file_ext) }}</span>
            </div>

            {{-- Action Buttons --}}
            <div class="d-flex gap-2">
                {{-- 1. ADD TO CART ICON --}}
                @if($licenses->first())
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="sfx">
                    <input type="hidden" name="id" value="{{ $sound->id }}">
                    <input type="hidden" name="license_id" value="{{ $licenses->first()->id }}">
                    <button type="submit" class="btn-circle bg-primary border-0 text-white" title="Add to Cart">
                        <i class="fas fa-plus"></i>
                    </button>
                </form>
                @endif

                {{-- 2. DOWNLOAD --}}
                <a href="{{ route('sound_effects.edit', $sound->slug) }}" class="btn-circle" title="Download">
                    <i class="fas fa-arrow-down"></i>
                </a>

                {{-- 3. FAVORITE --}}
                <button class="btn-circle" title="Favorite"><i class="far fa-heart"></i></button>
                
                {{-- 4. SHARE --}}
                <button class="btn-circle" title="Share"><i class="fas fa-share-alt"></i></button>
            </div>
        </div>
    </div>

    {{-- SIMILAR SOUNDS --}}
    <div class="mt-5">
        <h5 class="fw-bold text-white mb-4">Similar Sounds</h5>
        <div class="d-flex flex-column gap-1">
            @forelse($similar as $sim)
                <div class="d-flex align-items-center p-3 rounded hover-bg-dark border border-transparent">
                    <a href="{{ route('sound_effects.show', $sim->slug) }}" class="btn-circle bg-dark text-white me-3" style="width: 32px; height: 32px; font-size: 0.8rem;">
                        <i class="fas fa-play ps-1"></i>
                    </a>
                    <a href="{{ route('sound_effects.show', $sim->slug) }}" class="flex-grow-1 text-decoration-none">
                        <div class="text-white fw-bold" style="font-size: 0.95rem;">{{ $sim->title }}</div>
                        <div class="text-muted small">{{ $sim->category->name }}</div>
                    </a>
                    <span class="text-muted small">{{ gmdate("i:s", $sim->duration_seconds) }}</span>
                </div>
            @empty
                <p class="text-muted">No similar sounds available.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .es-big-play {
        width: 80px; height: 80px; border-radius: 50%;
        background: var(--es-play); color: white; border: none;
        font-size: 2rem; display: flex; align-items: center; justify-content: center;
        transition: 0.2s; cursor: pointer; flex-shrink: 0; box-shadow: 0 10px 30px rgba(255, 107, 0, 0.3);
    }
    .es-big-play:hover { transform: scale(1.05); }
    .hover-bg-dark:hover { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const audio = new Audio();
    const playBtn = document.getElementById('bh-detail-play');
    const progress = document.getElementById('bh-waveform-progress');
    const icon = playBtn ? playBtn.querySelector('i') : null;

    if (playBtn) {
        playBtn.addEventListener('click', function() {
            const src = this.dataset.audioSrc;
            if (!src) return alert('Preview not available');
            if (audio.src !== src) audio.src = src;
            
            if (audio.paused) {
                audio.play().then(() => { icon.classList.replace('fa-play', 'fa-pause'); icon.classList.remove('ps-1'); });
            } else {
                audio.pause(); icon.classList.replace('fa-pause', 'fa-play'); icon.classList.add('ps-1');
            }
        });
    }
    if (audio && progress) {
        audio.addEventListener('timeupdate', () => {
            if (audio.duration) progress.style.width = (audio.currentTime / audio.duration) * 100 + '%';
        });
    }
    audio.addEventListener('ended', () => {
        if(icon) { icon.classList.replace('fa-pause', 'fa-play'); icon.classList.add('ps-1'); }
        if(progress) progress.style.width = '0%';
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