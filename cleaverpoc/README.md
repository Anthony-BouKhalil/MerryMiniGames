# MerryMiniGames — Cleaver proof of concept

This isolated prototype uses [Cleaver](https://github.com/aschmelyun/cleaver) to render the Advent calendar and 31 game pages as static HTML. It keeps its source, build output, and PHP dependencies in this directory so it can be moved into a separate repository later.

## Build and preview

Requirements: PHP 8.2+ and Composer.

```sh
cd cleaverpoc
composer install --no-interaction
ADVENT_YEAR=2026 ADVENT_PREVIEW=true composer build
php -S 127.0.0.1:8081 -t dist
```

Open [http://localhost:8081](http://localhost:8081). `ADVENT_YEAR` defaults to the current year, and `ADVENT_PREVIEW=true` opens every door for the preview build. These values are baked into generated pages; rebuild after changing them. For a normal calendar build, omit `ADVENT_PREVIEW` or set it to `false`.

The generated site is in `dist/` and can be hosted by any static-file host. Cleaver's CLI renders pages from `resources/content/generated/`; the build script also copies the CSS and JavaScript into `dist/assets/`.

## GitHub Pages deployment

The repository-level GitHub Actions workflow builds this Cleaver site and deploys it to GitHub Pages whenever changes are pushed to `main` (or when manually triggered). In the repository settings, set **Pages → Build and deployment → Source** to **GitHub Actions**. The workflow automatically sets the correct base path for a project Pages site; for a user or organization site, it uses the domain root.

## Static-site trade-offs

Unlocking is checked in the visitor's browser using their local date and time zone. Since every game page is a static file, a visitor can open a future game's URL directly or change the browser code; this is a calendar experience, not access control. Game completion is saved in browser local storage on that device. Changing the year or preview mode requires rebuilding and redeploying the site.

Cleaver 1.6.4 was last released in 2022. This is a feasibility prototype, not yet a production migration; review the framework and its dependency maintenance before choosing it for a live site.