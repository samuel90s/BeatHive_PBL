<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeatHive — Discover Music & Sound Effects</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ============================================================
           TOKENS
        ============================================================ */
        :root {
            --c-bg:        #0c0d0f;
            --c-surface:   #141518;
            --c-surface-2: #1c1e23;
            --c-border:    rgba(255,255,255,.07);
            --c-border-2:  rgba(255,255,255,.12);
            --c-text:      #f0f1f3;
            --c-muted:     #7a7f8a;
            --c-subtle:    #3a3e47;
            --c-accent:    #6c63ff;
            --c-accent-2:  #00d4aa;
            --c-warn:      #f5a623;

            --font-display: 'Syne', sans-serif;
            --font-body:    'DM Sans', sans-serif;

            --r-sm:  8px;
            --r-md: 12px;
            --r-lg: 16px;
            --r-xl: 24px;

            --nav-h: 64px;
            --player-h: 72px;

            --ease: cubic-bezier(.4,0,.2,1);
        }

        /* ============================================================
           RESET
        ============================================================ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--font-body);
            background: var(--c-bg);
            color: var(--c-text);
            line-height: 1.6;
            overflow-x: hidden;
            padding-bottom: var(--player-h);
        }
        a { color: inherit; text-decoration: none; }
        button { cursor: pointer; font-family: inherit; }
        img { display: block; width: 100%; height: 100%; object-fit: cover; }

        /* ============================================================
           LAYOUT UTILS
        ============================================================ */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .section { padding: 80px 0; }
        .section--alt { background: var(--c-surface); }

        /* ============================================================
           NAV
        ============================================================ */
        .nav {
            position: fixed;
            inset: 0 0 auto;
            height: var(--nav-h);
            background: rgba(12,13,15,.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--c-border);
            z-index: 100;
            display: flex;
            align-items: center;
        }
        .nav__inner {
            display: flex;
            align-items: center;
            gap: 32px;
            width: 100%;
        }
        .nav__logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -.02em;
            color: var(--c-text);
            flex-shrink: 0;
        }
        .nav__logo span { color: var(--c-accent); }
        .nav__logo i { color: var(--c-accent); font-size: 1rem; }

        .nav__links {
            display: flex;
            gap: 4px;
            list-style: none;
            flex: 1;
        }
        .nav__links a {
            padding: 6px 12px;
            border-radius: var(--r-sm);
            font-size: .875rem;
            font-weight: 500;
            color: var(--c-muted);
            transition: color .2s var(--ease), background .2s var(--ease);
        }
        .nav__links a:hover { color: var(--c-text); background: var(--c-surface-2); }
        .nav__links a.active { color: var(--c-text); }

        .nav__search {
            position: relative;
            flex-shrink: 0;
        }
        .nav__search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--c-muted);
            font-size: .85rem;
        }
        .nav__search input {
            background: var(--c-surface-2);
            border: 1px solid var(--c-border);
            border-radius: 40px;
            padding: 8px 16px 8px 36px;
            color: var(--c-text);
            font-family: var(--font-body);
            font-size: .875rem;
            width: 240px;
            outline: none;
            transition: border-color .2s var(--ease), width .3s var(--ease);
        }
        .nav__search input::placeholder { color: var(--c-muted); }
        .nav__search input:focus {
            border-color: var(--c-accent);
            width: 300px;
        }

        .nav__actions { display: flex; gap: 8px; align-items: center; flex-shrink: 0; }
        .nav__btn {
            width: 36px; height: 36px;
            background: var(--c-surface-2);
            border: 1px solid var(--c-border);
            border-radius: 50%;
            color: var(--c-muted);
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
            transition: color .2s var(--ease), border-color .2s var(--ease);
        }
        .nav__btn:hover { color: var(--c-text); border-color: var(--c-border-2); }

        .nav__mobile-toggle {
            display: none;
            background: none; border: none;
            color: var(--c-text); font-size: 1.25rem;
            margin-left: auto;
        }

        /* ============================================================
           HERO
        ============================================================ */
        .hero {
            padding: calc(var(--nav-h) + 72px) 0 80px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 60% at 70% 20%, rgba(108,99,255,.12) 0%, transparent 60%),
                radial-gradient(ellipse 40% 40% at 20% 80%, rgba(0,212,170,.08) 0%, transparent 50%);
            pointer-events: none;
        }
        .hero__content { position: relative; max-width: 680px; }
        .hero__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(108,99,255,.1);
            border: 1px solid rgba(108,99,255,.25);
            border-radius: 40px;
            padding: 4px 12px;
            font-size: .78rem;
            font-weight: 500;
            color: #a09af8;
            letter-spacing: .04em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .hero__title {
            font-family: var(--font-display);
            font-size: clamp(2.2rem, 5vw, 3.5rem);
            font-weight: 800;
            letter-spacing: -.03em;
            line-height: 1.1;
            margin-bottom: 20px;
        }
        .hero__title em {
            font-style: normal;
            background: linear-gradient(120deg, var(--c-accent), var(--c-accent-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero__sub {
            font-size: 1.05rem;
            color: var(--c-muted);
            margin-bottom: 40px;
            max-width: 520px;
        }
        .hero__cta { display: flex; gap: 12px; flex-wrap: wrap; }

        .hero__stats {
            display: flex;
            gap: 40px;
            margin-top: 56px;
            padding-top: 40px;
            border-top: 1px solid var(--c-border);
        }
        .stat__num {
            font-family: var(--font-display);
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--c-text);
        }
        .stat__label { font-size: .8rem; color: var(--c-muted); margin-top: 2px; }

        /* ============================================================
           BUTTONS
        ============================================================ */
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px;
            font-family: var(--font-body);
            font-size: .9rem;
            font-weight: 500;
            border-radius: var(--r-md);
            border: none;
            transition: all .2s var(--ease);
            white-space: nowrap;
        }
        .btn--primary {
            background: var(--c-accent);
            color: #fff;
            box-shadow: 0 4px 20px rgba(108,99,255,.3);
        }
        .btn--primary:hover {
            background: #7c74ff;
            transform: translateY(-1px);
            box-shadow: 0 6px 28px rgba(108,99,255,.4);
        }
        .btn--ghost {
            background: var(--c-surface-2);
            color: var(--c-text);
            border: 1px solid var(--c-border);
        }
        .btn--ghost:hover {
            border-color: var(--c-border-2);
            background: #22252c;
        }
        .btn--sm { padding: 7px 14px; font-size: .8rem; border-radius: var(--r-sm); }
        .btn--lg { padding: 13px 28px; font-size: 1rem; }

        /* ============================================================
           SECTION HEADER
        ============================================================ */
        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 32px;
        }
        .section-header__title {
            font-family: var(--font-display);
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -.02em;
        }
        .section-header__sub {
            font-size: .875rem;
            color: var(--c-muted);
            margin-top: 4px;
        }
        .section-header__link {
            font-size: .85rem;
            color: var(--c-accent);
            display: flex; align-items: center; gap: 5px;
            flex-shrink: 0;
            transition: gap .2s var(--ease);
        }
        .section-header__link:hover { gap: 8px; }

        /* ============================================================
           CATEGORIES
        ============================================================ */
        .categories { padding: 40px 0; background: var(--c-surface); }
        .categories__grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
        }
        .cat-card {
            background: var(--c-bg);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            padding: 20px 16px;
            text-align: center;
            transition: border-color .2s var(--ease), transform .2s var(--ease);
            display: block;
        }
        .cat-card:hover { border-color: rgba(108,99,255,.4); transform: translateY(-2px); }
        .cat-card__icon {
            width: 48px; height: 48px;
            background: rgba(108,99,255,.1);
            border-radius: var(--r-md);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px;
            font-size: 1.1rem;
            color: var(--c-accent);
            transition: background .2s var(--ease);
        }
        .cat-card:hover .cat-card__icon { background: rgba(108,99,255,.2); }
        .cat-card__name {
            font-family: var(--font-display);
            font-size: .9rem;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .cat-card__count { font-size: .75rem; color: var(--c-muted); }

        /* ============================================================
           TRACK GRID
        ============================================================ */
        .tracks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
        }
        .track-card {
            background: var(--c-surface);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            overflow: hidden;
            transition: border-color .2s var(--ease), transform .2s var(--ease);
        }
        .track-card:hover { border-color: var(--c-border-2); transform: translateY(-3px); }

        .track-card__thumb {
            position: relative;
            height: 160px;
            background: var(--c-surface-2);
        }
        .track-card__thumb img { object-fit: cover; }
        .track-card__play {
            position: absolute;
            inset: 0;
            display: flex; align-items: center; justify-content: center;
            background: rgba(0,0,0,.5);
            opacity: 0;
            transition: opacity .2s var(--ease);
        }
        .track-card:hover .track-card__play { opacity: 1; }
        .track-card__play-btn {
            width: 44px; height: 44px;
            background: #fff;
            border: none;
            border-radius: 50%;
            color: var(--c-accent);
            font-size: 1rem;
            display: flex; align-items: center; justify-content: center;
            transition: transform .15s var(--ease);
        }
        .track-card__play-btn:hover { transform: scale(1.1); }

        .track-card__body { padding: 14px 16px; }
        .track-card__meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        .tag {
            display: inline-block;
            background: rgba(108,99,255,.12);
            color: #a09af8;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 500;
        }
        .track-card__dur { font-size: .75rem; color: var(--c-muted); }
        .track-card__title {
            font-family: var(--font-display);
            font-size: .95rem;
            font-weight: 600;
            letter-spacing: -.01em;
            margin-bottom: 3px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .track-card__artist { font-size: .8rem; color: var(--c-muted); }

        /* ============================================================
           SFX GRID
        ============================================================ */
        .sfx-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        .sfx-card {
            background: var(--c-surface);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            padding: 24px;
            display: flex;
            gap: 16px;
            transition: border-color .2s var(--ease);
        }
        .sfx-card:hover { border-color: rgba(108,99,255,.3); }
        .sfx-card__icon {
            width: 48px; height: 48px;
            background: rgba(108,99,255,.1);
            border-radius: var(--r-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            color: var(--c-accent);
            flex-shrink: 0;
        }
        .sfx-card__body { flex: 1; }
        .sfx-card__title {
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .sfx-card__desc { font-size: .85rem; color: var(--c-muted); margin-bottom: 16px; }
        .sfx-card__foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sfx-card__count { font-size: .8rem; color: var(--c-muted); }

        /* ============================================================
           RECENT LIST (horizontal scroll)
        ============================================================ */
        .recent-scroll {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            padding-bottom: 8px;
            scrollbar-width: none;
        }
        .recent-scroll::-webkit-scrollbar { display: none; }
        .recent-card {
            background: var(--c-surface);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            overflow: hidden;
            min-width: 280px;
            flex-shrink: 0;
            display: flex;
            transition: border-color .2s var(--ease);
        }
        .recent-card:hover { border-color: var(--c-border-2); }
        .recent-card__thumb { width: 100px; flex-shrink: 0; }
        .recent-card__body { padding: 14px 16px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .recent-card__badge {
            display: inline-block;
            background: rgba(245,166,35,.15);
            color: var(--c-warn);
            padding: 2px 8px;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .recent-card__title {
            font-family: var(--font-display);
            font-size: .9rem;
            font-weight: 600;
            margin-bottom: 3px;
        }
        .recent-card__meta { font-size: .78rem; color: var(--c-muted); margin-bottom: 10px; }
        .recent-card__actions { display: flex; gap: 6px; }

        /* ============================================================
           AUDIO PLAYER (fixed bottom)
        ============================================================ */
        .player {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            height: var(--player-h);
            background: rgba(20,21,24,.98);
            border-top: 1px solid var(--c-border);
            backdrop-filter: blur(20px);
            z-index: 100;
            transform: translateY(100%);
            transition: transform .3s var(--ease);
        }
        .player.active { transform: translateY(0); }
        .player__inner {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            height: 100%;
            gap: 24px;
        }

        /* left: track info */
        .player__track { display: flex; align-items: center; gap: 12px; }
        .player__thumb {
            width: 44px; height: 44px;
            border-radius: var(--r-sm);
            background: var(--c-surface-2);
            overflow: hidden;
            flex-shrink: 0;
        }
        .player__title { font-weight: 500; font-size: .9rem; }
        .player__artist { font-size: .78rem; color: var(--c-muted); }

        /* center: controls */
        .player__controls { display: flex; flex-direction: column; align-items: center; gap: 10px; }
        .player__btns { display: flex; align-items: center; gap: 8px; }
        .player__btn {
            width: 32px; height: 32px;
            background: none; border: none;
            color: var(--c-muted);
            font-size: .9rem;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
            transition: color .2s var(--ease), background .2s var(--ease);
        }
        .player__btn:hover { color: var(--c-text); background: var(--c-surface-2); }
        .player__btn--main {
            width: 38px; height: 38px;
            background: var(--c-text);
            color: var(--c-bg);
            font-size: .95rem;
        }
        .player__btn--main:hover { background: var(--c-accent); color: #fff; }

        .player__progress { display: flex; align-items: center; gap: 10px; width: 380px; }
        .player__time { font-size: .75rem; color: var(--c-muted); flex-shrink: 0; }
        .player__bar {
            flex: 1; height: 3px;
            background: var(--c-surface-2);
            border-radius: 2px;
            cursor: pointer;
            position: relative;
        }
        .player__fill {
            position: absolute; top: 0; left: 0;
            height: 100%; width: 0%;
            background: var(--c-accent);
            border-radius: 2px;
            pointer-events: none;
        }

        /* right: extra actions */
        .player__extras {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
        }
        .player__close {
            background: none; border: none;
            color: var(--c-muted); font-size: .9rem;
            padding: 8px;
            margin-left: 8px;
            transition: color .2s var(--ease);
        }
        .player__close:hover { color: var(--c-text); }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 1024px) {
            .categories__grid { grid-template-columns: repeat(3, 1fr); }
            .sfx-grid { grid-template-columns: 1fr; }
            .nav__links { display: none; }
            .nav__search input { width: 180px; }
            .player__progress { width: 240px; }
        }

        @media (max-width: 768px) {
            .section { padding: 56px 0; }
            .hero { padding: calc(var(--nav-h) + 48px) 0 56px; }
            .hero__stats { gap: 24px; flex-wrap: wrap; }
            .categories__grid { grid-template-columns: repeat(2, 1fr); }
            .tracks-grid { grid-template-columns: repeat(2, 1fr); }
            .nav__search { display: none; }
            .nav__mobile-toggle { display: block; }
            .player__inner { grid-template-columns: 1fr auto; }
            .player__extras { display: none; }
            .player__progress { width: 160px; }
        }

        @media (max-width: 480px) {
            .container { padding: 0 16px; }
            .hero__title { font-size: 1.9rem; }
            .categories__grid { grid-template-columns: repeat(2, 1fr); }
            .tracks-grid { grid-template-columns: 1fr; }
            .player__progress { display: none; }
        }
    </style>
</head>
<body>

    <!-- ======================================================
         NAV
    ====================================================== -->
    <nav class="nav">
        <div class="container">
            <div class="nav__inner">
                <a href="{{ route('discover') }}" class="nav__logo">
                    <i class="fas fa-hexagon"></i>
                    Beat<span>Hive</span>
                </a>

                <ul class="nav__links">
                    <li><a href="#music">Music</a></li>
                    <li><a href="#scoring">Soundscoring</a></li>
                    <li><a href="#ambience">Ambience</a></li>
                    <li><a href="#soundscape">Soundscape</a></li>
                    <li><a href="#foley">Foley</a></li>
                    <li><a href="#sfx">SFX</a></li>
                </ul>

                <div class="nav__search">
                    <i class="fas fa-search"></i>
                    <input type="text" id="globalSearch" placeholder="Search tracks, effects…">
                </div>

                <div class="nav__actions">
                    <a href="{{ route('profile.index') }}" class="nav__btn">
                        <i class="fas fa-user"></i>
                    </a>
                </div>

                <button class="nav__mobile-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>


    <!-- ======================================================
         HERO
    ====================================================== -->
    <section class="hero">
        <div class="container">
            <div class="hero__content">
                <div class="hero__eyebrow">
                    <i class="fas fa-bolt"></i> 35,000+ Audio Assets
                </div>
                <h1 class="hero__title">
                    The Sound Library<br>Built for <em>Creators</em>
                </h1>
                <p class="hero__sub">
                    Professional music tracks and sound effects, royalty-free and ready to use in your next project.
                </p>
                <div class="hero__cta">
                    <a href="#music" class="btn btn--primary btn--lg">
                        <i class="fas fa-music"></i> Browse Music
                    </a>
                    <a href="#sfx" class="btn btn--ghost btn--lg">
                        <i class="fas fa-waveform-lines"></i> Browse SFX
                    </a>
                </div>

                <div class="hero__stats">
                    <div>
                        <div class="stat__num">{{ $totalTracks ?? '10k' }}+</div>
                        <div class="stat__label">Music Tracks</div>
                    </div>
                    <div>
                        <div class="stat__num">25k+</div>
                        <div class="stat__label">Sound Effects</div>
                    </div>
                    <div>
                        <div class="stat__num">∞</div>
                        <div class="stat__label">Downloads</div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ======================================================
         CATEGORIES
    ====================================================== -->
    <section class="categories">
        <div class="container">
            <div class="categories__grid">
                <a href="{{ route('tracks.index') }}" class="cat-card">
                    <div class="cat-card__icon"><i class="fas fa-music"></i></div>
                    <div class="cat-card__name">Music</div>
                    <div class="cat-card__count">{{ $totalTracks ?? '10,000' }}+ tracks</div>
                </a>
                <a href="{{ route('soundscoring') }}" class="cat-card">
                    <div class="cat-card__icon"><i class="fas fa-film"></i></div>
                    <div class="cat-card__name">Soundscoring</div>
                    <div class="cat-card__count">1,240+ files</div>
                </a>
                <a href="{{ route('ambience') }}" class="cat-card">
                    <div class="cat-card__icon"><i class="fas fa-cloud-sun"></i></div>
                    <div class="cat-card__name">Ambience</div>
                    <div class="cat-card__count">3,450+ files</div>
                </a>
                <a href="{{ route('soundscape') }}" class="cat-card">
                    <div class="cat-card__icon"><i class="fas fa-globe"></i></div>
                    <div class="cat-card__name">Soundscape</div>
                    <div class="cat-card__count">890+ files</div>
                </a>
                <a href="{{ route('foley') }}" class="cat-card">
                    <div class="cat-card__icon"><i class="fas fa-shoe-prints"></i></div>
                    <div class="cat-card__name">Foley</div>
                    <div class="cat-card__count">5,670+ files</div>
                </a>
                <a href="{{ route('sound_effects.index') }}" class="cat-card">
                    <div class="cat-card__icon"><i class="fas fa-waveform-lines"></i></div>
                    <div class="cat-card__name">All SFX</div>
                    <div class="cat-card__count">25,000+ files</div>
                </a>
            </div>
        </div>
    </section>


    <!-- ======================================================
         FEATURED MUSIC
    ====================================================== -->
    <section id="music" class="section">
        <div class="container">
            <div class="section-header">
                <div>
                    <div class="section-header__title">Featured Music</div>
                    <div class="section-header__sub">Popular tracks from our library</div>
                </div>
                <a href="{{ route('tracks.index') }}" class="section-header__link">
                    View all <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="tracks-grid">
                @forelse($tracks as $track)
                <div class="track-card">
                    <div class="track-card__thumb">
                        <img src="{{ $track->cover_image ?? 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400&q=80' }}" alt="{{ $track->title }}">
                        <div class="track-card__play">
                            <button class="track-card__play-btn js-play-btn" data-title="{{ $track->title }}" data-artist="{{ $track->artist }}">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                    </div>
                    <div class="track-card__body">
                        <div class="track-card__meta">
                            <span class="tag">{{ $track->genre->name ?? 'Unknown' }}</span>
                            <span class="track-card__dur">{{ $track->duration ?? '3:45' }}</span>
                        </div>
                        <div class="track-card__title">{{ $track->title }}</div>
                        <div class="track-card__artist">{{ $track->artist }}</div>
                    </div>
                </div>
                @empty
                @foreach([
                    ['title'=>'Urban Dreams','artist'=>'Echo Wave','genre'=>'Lo-Fi','dur'=>'3:42','img'=>'photo-1493225457124-a3eb161ffa5f'],
                    ['title'=>'Midnight Drive','artist'=>'Synth Collective','genre'=>'Synthwave','dur'=>'4:20','img'=>'photo-1511379938547-c1f69419868d'],
                    ['title'=>'Coastal Breeze','artist'=>'Ocean Echo','genre'=>'Ambient','dur'=>'5:22','img'=>'photo-1470225620780-dba8ba36b745'],
                    ['title'=>'Digital Dawn','artist'=>'Neon Future','genre'=>'Electronic','dur'=>'3:58','img'=>'photo-1514320291840-2e0a9bf2a9ae'],
                    ['title'=>'Golden Hour','artist'=>'Soft Lens','genre'=>'Chill','dur'=>'4:05','img'=>'photo-1558618666-fcd25c85cd64'],
                    ['title'=>'Gravity Well','artist'=>'Dark Matter','genre'=>'Cinematic','dur'=>'6:12','img'=>'photo-1478737270239-2f02b77fc618'],
                    ['title'=>'Morning Static','artist'=>'Drift','genre'=>'Indie','dur'=>'3:30','img'=>'photo-1459749411175-04bf5292ceea'],
                    ['title'=>'Neon Pulse','artist'=>'Ctrl+Alt','genre'=>'House','dur'=>'5:48','img'=>'photo-1504593811423-6dd665756598'],
                ] as $t)
                <div class="track-card">
                    <div class="track-card__thumb">
                        <img src="https://images.unsplash.com/{{ $t['img'] }}?w=400&q=80" alt="{{ $t['title'] }}">
                        <div class="track-card__play">
                            <button class="track-card__play-btn js-play-btn" data-title="{{ $t['title'] }}" data-artist="{{ $t['artist'] }}">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                    </div>
                    <div class="track-card__body">
                        <div class="track-card__meta">
                            <span class="tag">{{ $t['genre'] }}</span>
                            <span class="track-card__dur">{{ $t['dur'] }}</span>
                        </div>
                        <div class="track-card__title">{{ $t['title'] }}</div>
                        <div class="track-card__artist">{{ $t['artist'] }}</div>
                    </div>
                </div>
                @endforeach
                @endforelse
            </div>
        </div>
    </section>


    <!-- ======================================================
         SFX CATEGORIES
    ====================================================== -->
    <section id="sfx" class="section section--alt">
        <div class="container">
            <div class="section-header">
                <div>
                    <div class="section-header__title">Sound Effects Library</div>
                    <div class="section-header__sub">Professional SFX for every scene</div>
                </div>
                <a href="{{ route('sound_effects.index') }}" class="section-header__link">
                    Browse all SFX <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="sfx-grid">
                <div id="scoring" class="sfx-card">
                    <div class="sfx-card__icon"><i class="fas fa-film"></i></div>
                    <div class="sfx-card__body">
                        <div class="sfx-card__title">Soundscoring</div>
                        <div class="sfx-card__desc">Cinematic scores for film, games, and trailers. Epic orchestral to subtle ambient textures.</div>
                        <div class="sfx-card__foot">
                            <span class="sfx-card__count">1,240+ files</span>
                            <a href="{{ route('soundscoring') }}" class="btn btn--ghost btn--sm">Browse</a>
                        </div>
                    </div>
                </div>

                <div id="ambience" class="sfx-card">
                    <div class="sfx-card__icon"><i class="fas fa-cloud-sun"></i></div>
                    <div class="sfx-card__body">
                        <div class="sfx-card__title">Ambience</div>
                        <div class="sfx-card__desc">City streets, forests, coffee shops, rain. Set the perfect atmosphere for any scene.</div>
                        <div class="sfx-card__foot">
                            <span class="sfx-card__count">3,450+ files</span>
                            <a href="{{ route('ambience') }}" class="btn btn--ghost btn--sm">Browse</a>
                        </div>
                    </div>
                </div>

                <div id="soundscape" class="sfx-card">
                    <div class="sfx-card__icon"><i class="fas fa-globe"></i></div>
                    <div class="sfx-card__body">
                        <div class="sfx-card__title">Soundscape</div>
                        <div class="sfx-card__desc">Immersive audio environments — from tropical rainforests to bustling marketplaces.</div>
                        <div class="sfx-card__foot">
                            <span class="sfx-card__count">890+ files</span>
                            <a href="{{ route('soundscape') }}" class="btn btn--ghost btn--sm">Browse</a>
                        </div>
                    </div>
                </div>

                <div id="foley" class="sfx-card">
                    <div class="sfx-card__icon"><i class="fas fa-shoe-prints"></i></div>
                    <div class="sfx-card__body">
                        <div class="sfx-card__title">Foley</div>
                        <div class="sfx-card__desc">Footsteps, door creaks, glass breaking, paper rustling — details that bring scenes to life.</div>
                        <div class="sfx-card__foot">
                            <span class="sfx-card__count">5,670+ files</span>
                            <a href="{{ route('foley') }}" class="btn btn--ghost btn--sm">Browse</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ======================================================
         RECENTLY ADDED
    ====================================================== -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div>
                    <div class="section-header__title">Recently Added</div>
                    <div class="section-header__sub">Fresh uploads this week</div>
                </div>
                <a href="{{ route('tracks.index') }}?sort=newest" class="section-header__link">
                    View all new <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="recent-scroll">
                @forelse($tracks->take(5) as $track)
                <div class="recent-card">
                    <div class="recent-card__thumb">
                        <img src="{{ $track->cover_image ?? 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=200&q=80' }}" alt="{{ $track->title }}">
                    </div>
                    <div class="recent-card__body">
                        <span class="recent-card__badge">New</span>
                        <div class="recent-card__title">{{ $track->title }}</div>
                        <div class="recent-card__meta">{{ $track->artist }} · {{ $track->genre->name ?? 'Unknown' }}</div>
                        <div class="recent-card__actions">
                            <button class="btn btn--ghost btn--sm js-play-btn" data-title="{{ $track->title }}" data-artist="{{ $track->artist }}">
                                <i class="fas fa-play"></i> Play
                            </button>
                            <button class="btn btn--primary btn--sm">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                @foreach([
                    ['title'=>'Ocean Waves','artist'=>'Nature Lab','genre'=>'Ambience','img'=>'photo-1505118380757-91f5f5632de0'],
                    ['title'=>'City Rain','artist'=>'Urban Sounds','genre'=>'Foley','img'=>'photo-1534274988757-a28bf1a57c17'],
                    ['title'=>'Deep Forest','artist'=>'Biome Audio','genre'=>'Soundscape','img'=>'photo-1448375240586-882707db888b'],
                    ['title'=>'Ember','artist'=>'Slow Burn','genre'=>'Cinematic','img'=>'photo-1478737270239-2f02b77fc618'],
                    ['title'=>'Voltage','artist'=>'Circuit','genre'=>'Electronic','img'=>'photo-1504593811423-6dd665756598'],
                ] as $r)
                <div class="recent-card">
                    <div class="recent-card__thumb">
                        <img src="https://images.unsplash.com/{{ $r['img'] }}?w=200&q=80" alt="{{ $r['title'] }}">
                    </div>
                    <div class="recent-card__body">
                        <span class="recent-card__badge">New</span>
                        <div class="recent-card__title">{{ $r['title'] }}</div>
                        <div class="recent-card__meta">{{ $r['artist'] }} · {{ $r['genre'] }}</div>
                        <div class="recent-card__actions">
                            <button class="btn btn--ghost btn--sm js-play-btn" data-title="{{ $r['title'] }}" data-artist="{{ $r['artist'] }}">
                                <i class="fas fa-play"></i> Play
                            </button>
                            <button class="btn btn--primary btn--sm">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
                @endforelse
            </div>
        </div>
    </section>


    <!-- ======================================================
         AUDIO PLAYER
    ====================================================== -->
    <div class="player" id="player">
        <div class="container">
            <div class="player__inner">

                <!-- Track info -->
                <div class="player__track">
                    <div class="player__thumb" id="playerThumb"></div>
                    <div>
                        <div class="player__title" id="playerTitle">Select a track</div>
                        <div class="player__artist" id="playerArtist">BeatHive</div>
                    </div>
                </div>

                <!-- Controls -->
                <div class="player__controls">
                    <div class="player__btns">
                        <button class="player__btn" id="prevBtn"><i class="fas fa-backward-step"></i></button>
                        <button class="player__btn player__btn--main" id="playPauseBtn"><i class="fas fa-play"></i></button>
                        <button class="player__btn" id="nextBtn"><i class="fas fa-forward-step"></i></button>
                    </div>
                    <div class="player__progress">
                        <span class="player__time" id="currentTime">0:00</span>
                        <div class="player__bar" id="progressBar">
                            <div class="player__fill" id="progressFill"></div>
                        </div>
                        <span class="player__time" id="totalTime">3:45</span>
                    </div>
                </div>

                <!-- Extras -->
                <div class="player__extras">
                    <button class="player__btn"><i class="fas fa-shuffle"></i></button>
                    <button class="player__btn"><i class="fas fa-repeat"></i></button>
                    <button class="player__btn"><i class="fas fa-heart"></i></button>
                    <button class="player__btn"><i class="fas fa-download"></i></button>
                    <button class="player__close" id="closePlayer"><i class="fas fa-xmark"></i></button>
                </div>

            </div>
        </div>
    </div>


    <!-- ======================================================
         JS
    ====================================================== -->
    <script>
    (() => {
        const player       = document.getElementById('player');
        const playPauseBtn = document.getElementById('playPauseBtn');
        const closePlayer  = document.getElementById('closePlayer');
        const progressFill = document.getElementById('progressFill');
        const currentTimeEl= document.getElementById('currentTime');
        const totalTimeEl  = document.getElementById('totalTime');
        const playerTitle  = document.getElementById('playerTitle');
        const playerArtist = document.getElementById('playerArtist');

        let audioInterval = null;
        let isPlaying = false;
        let progress = 0;
        const TOTAL = 225; // seconds

        const fmt = s => `${Math.floor(s/60)}:${String(s%60).padStart(2,'0')}`;

        function openTrack(title, artist) {
            playerTitle.textContent  = title;
            playerArtist.textContent = artist;
            player.classList.add('active');
            startPlay();
        }

        function startPlay() {
            isPlaying = true;
            playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
            clearInterval(audioInterval);
            audioInterval = setInterval(() => {
                progress = Math.min(progress + 0.5, 100);
                progressFill.style.width = progress + '%';
                const cur = Math.floor((progress / 100) * TOTAL);
                currentTimeEl.textContent = fmt(cur);
                totalTimeEl.textContent   = fmt(TOTAL);
                if (progress >= 100) { clearInterval(audioInterval); isPlaying = false; progress = 0; playPauseBtn.innerHTML = '<i class="fas fa-play"></i>'; }
            }, 100);
        }

        function pausePlay() {
            isPlaying = false;
            playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
            clearInterval(audioInterval);
        }

        // Play buttons (track cards + recent cards)
        document.addEventListener('click', e => {
            const btn = e.target.closest('.js-play-btn');
            if (!btn) return;
            openTrack(btn.dataset.title || 'Track', btn.dataset.artist || 'Artist');
        });

        // Play/pause toggle
        playPauseBtn.addEventListener('click', () => isPlaying ? pausePlay() : startPlay());

        // Close
        closePlayer.addEventListener('click', () => {
            pausePlay();
            progress = 0;
            progressFill.style.width = '0%';
            player.classList.remove('active');
        });

        // Progress bar click
        document.getElementById('progressBar').addEventListener('click', e => {
            const rect = e.currentTarget.getBoundingClientRect();
            progress = ((e.clientX - rect.left) / rect.width) * 100;
            progressFill.style.width = progress + '%';
            const cur = Math.floor((progress / 100) * TOTAL);
            currentTimeEl.textContent = fmt(cur);
        });

        // Global search
        const searchInput = document.getElementById('globalSearch');
        if (searchInput) {
            searchInput.addEventListener('keypress', e => {
                if (e.key === 'Enter' && searchInput.value.trim()) {
                    window.location.href = `{{ route('tracks.index') }}?search=${encodeURIComponent(searchInput.value)}`;
                }
            });
        }

        // Mobile menu
        const toggle = document.getElementById('menuToggle');
        if (toggle) {
            const links = document.querySelector('.nav__links');
            toggle.addEventListener('click', () => links.classList.toggle('show'));
            document.addEventListener('click', e => {
                if (!links.contains(e.target) && e.target !== toggle) links.classList.remove('show');
            });
        }

        // Mobile nav show style
        const style = document.createElement('style');
        style.textContent = `.nav__links.show { display: flex !important; position: absolute; top: var(--nav-h); left: 0; right: 0; background: rgba(12,13,15,.98); flex-direction: column; padding: 16px 24px; border-bottom: 1px solid var(--c-border); }`;
        document.head.appendChild(style);

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const id = a.getAttribute('href');
                if (id === '#') return;
                const el = document.querySelector(id);
                if (el) { e.preventDefault(); window.scrollTo({ top: el.offsetTop - 72, behavior: 'smooth' }); }
            });
        });

        // Nav opacity on scroll
        const nav = document.querySelector('.nav');
        window.addEventListener('scroll', () => {
            nav.style.background = window.scrollY > 20 ? 'rgba(12,13,15,.98)' : 'rgba(12,13,15,.9)';
        }, { passive: true });
    })();
    </script>
</body>
</html>