<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#124734">
    <title>31 Days of Christmas Games</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="page-shell" data-calendar data-year="{{ config('advent.year') }}">
        <header class="hero">
            <div class="hero-art" aria-hidden="true">🎄</div>
            <p class="eyebrow">A little festive fun, every day</p>
            <h1>31 Days of<br><span>Christmas Games</span></h1>
            <p class="countdown">
                @if ($isChristmas)
                    It’s Christmas Day! 🎅
                @elseif ($sleeps > 0)
                    {{ $sleeps }} {{ $sleeps === 1 ? 'sleep' : 'sleeps' }} until Christmas
                @else
                    Merry Christmas! 🎅
                @endif
            </p>
            <p class="intro">Open a door for a tiny festive challenge. New doors unlock daily.</p>
        </header>

        <section class="calendar-card" aria-label="Christmas game calendar">
            <div class="calendar-heading">
                <div>
                    <p class="eyebrow">December {{ config('advent.year') }}</p>
                    <h2>Your daily dose of cheer</h2>
                </div>
                <p class="progress" data-progress>⭐ 0 / 31</p>
            </div>

            <div class="door-grid">
                @foreach ($doors as $door)
                    @if ($door['unlocked'])
                        <a class="door" data-door="{{ $door['day'] }}" href="{{ route('games.show', $door['day']) }}" aria-label="Play day {{ $door['day'] }}">
                            <span class="door-number">{{ $door['day'] }}</span>
                            <span class="door-icon" aria-hidden="true">🎁</span>
                        </a>
                    @else
                        <div class="door is-locked" data-door="{{ $door['day'] }}" aria-label="Day {{ $door['day'] }} is locked">
                            <span class="door-number">{{ $door['day'] }}</span>
                            <span class="door-icon" aria-hidden="true">🔒</span>
                        </div>
                    @endif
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
</body>
</html>