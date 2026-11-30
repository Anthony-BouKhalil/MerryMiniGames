<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#124734">
    <title>{{ $title }}</title>
    <base href="{{ $baseHref }}">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
    <main class="page-shell" data-calendar data-year="{{ $year }}" data-preview="{{ $preview ? 'true' : 'false' }}">
        <header class="hero">
            <div class="hero-art" aria-hidden="true">🎄</div>
            <p class="eyebrow">A little festive fun, every day</p>
            <h1>31 Days of<br><span>Christmas Games</span></h1>
            <p class="countdown" data-countdown></p>
            <p class="intro">Open a door for a tiny festive challenge. New doors unlock daily.</p>
        </header>

        <section class="calendar-card" aria-label="Christmas game calendar">
            <div class="calendar-heading">
                <div>
                    <p class="eyebrow">December {{ $year }}</p>
                    <h2>Your daily dose of cheer</h2>
                </div>
                <p class="progress" data-progress>⭐ 0 / 31</p>
            </div>

            <div class="door-grid">
                @foreach ($doors as $door)
                    <div class="door is-locked" data-door="{{ $door->day }}" data-game-href="games/{{ $door->day }}/" aria-label="Day {{ $door->day }} is locked">
                        <span class="door-number">{{ $door->day }}</span>
                        <span class="door-icon" aria-hidden="true">🔒</span>
                    </div>
                @endforeach
            </div>

            @if ($preview)
                <p class="preview-note">Local preview is on. All doors are open for testing.</p>
            @else
                <p class="calendar-note">Your cleared games are saved in this browser on this device. Come back tomorrow for the next game!</p>
            @endif
        </section>
        <footer>
            <p>Made with a little Christmas magic <span aria-hidden="true">✦</span></p>
            <nav class="footer-links" aria-label="Creator links">
                <a href="https://github.com/Anthony-BouKhalil" target="_blank" rel="noopener noreferrer">More of my work on GitHub</a>
                <a href="https://github.com/sponsors/Anthony-BouKhalil" target="_blank" rel="noopener noreferrer">Support me on GitHub Sponsors</a>
            </nav>
        </footer>
    </main>
    <script type="module" src="assets/js/app.js"></script>
</body>
</html>