<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#124734">
    <title>Day {{ $game['day'] }}: {{ $game['title'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="game-shell" data-game-page>
        <a class="back-link" href="{{ route('advent.index') }}">← <span>Calendar</span></a>
        <header class="game-heading">
            <p class="eyebrow">Day {{ $game['day'] }} of {{ config('advent.year') }}</p>
            <h1>{{ $game['title'] }}</h1>
            <p class="game-instructions" data-instructions></p>
        </header>
        <p class="game-hud" data-hud aria-live="polite"></p>
        <section class="game-stage" data-stage aria-label="Game area"></section>
        <div class="game-overlay" data-overlay role="dialog" aria-modal="true" aria-live="polite">
            <div class="overlay-card" data-overlay-content></div>
        </div>
    </main>
    <script>
        window.ADVENT_GAME = {{ Illuminate\Support\Js::from($game) }};
    </script>
</body>
</html>