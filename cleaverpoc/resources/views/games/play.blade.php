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
    <main class="game-shell" data-game-page>
        <a class="back-link" href="./">← <span>Calendar</span></a>
        <header class="game-heading">
            <p class="eyebrow">Day {{ $game->day }} of {{ $game->year }}</p>
            <h1>{{ $game->title }}</h1>
            <p class="game-instructions" data-instructions></p>
        </header>
        <p class="game-hud" data-hud aria-live="polite"></p>
        <div class="game-board">
            <section class="game-stage" data-stage aria-label="Game area"></section>
            <div class="game-overlay" data-overlay role="dialog" aria-modal="true" aria-live="polite">
                <div class="overlay-card" data-overlay-content></div>
            </div>
        </div>
    </main>
    <script>
        window.ADVENT_GAME = {!! json_encode($game, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};
    </script>
    <script type="module" src="assets/js/app.js"></script>
</body>
</html>