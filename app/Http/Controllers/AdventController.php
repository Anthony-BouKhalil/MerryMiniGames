<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AdventController extends Controller
{
    private const THEMES = [
        ['name' => 'Gift', 'good' => '🎁', 'bad' => '🪨'],
        ['name' => 'Cookie', 'good' => '🍪', 'bad' => '🥦'],
        ['name' => 'Elf', 'good' => '🧝', 'bad' => '🔥'],
        ['name' => 'Star', 'good' => '⭐', 'bad' => '☄️'],
        ['name' => 'Snowflake', 'good' => '❄️', 'bad' => '🔥'],
        ['name' => 'Candy', 'good' => '🍬', 'bad' => '🪨'],
        ['name' => 'Bell', 'good' => '🔔', 'bad' => '🪨'],
        ['name' => 'Tree', 'good' => '🎄', 'bad' => '🔥'],
    ];

    private const TYPES = ['catch', 'pop', 'memory', 'sequence', 'timing', 'count'];

    private function visitorNow(Request $request): CarbonImmutable
    {
        $timezone = $request->cookie('tz');

        if (! is_string($timezone) || ! in_array($timezone, DateTimeZone::listIdentifiers(), true)) {
            $timezone = config('advent.fallback_tz');
        }

        return CarbonImmutable::now($timezone);
    }

    private function isUnlocked(int $day, CarbonImmutable $now): bool
    {
        if (config('advent.preview') && app()->environment('local')) {
            return true;
        }

        $opens = CarbonImmutable::create(
            config('advent.year'),
            12,
            $day,
            0,
            0,
            0,
            $now->getTimezone(),
        );

        return $now->greaterThanOrEqualTo($opens);
    }

    public function index(Request $request): Response
    {
        $now = $this->visitorNow($request);
        $christmas = CarbonImmutable::create(
            config('advent.year'), 12, 25, 0, 0, 0, $now->getTimezone(),
        );
        $doors = collect(range(1, 31))->map(fn (int $day) => [
            'day' => $day,
            'unlocked' => $this->isUnlocked($day, $now),
        ]);

        return response()
            ->view('advent.index', [
                'doors' => $doors,
                'preview' => config('advent.preview') && app()->environment('local'),
                'sleeps' => (int) $now->startOfDay()->diffInDays($christmas, false),
                'isChristmas' => $now->isSameDay($christmas),
            ])
            ->header('Cache-Control', 'private, no-store');
    }

    public function show(Request $request, int $day): Response
    {
        abort_unless($day >= 1 && $day <= 31, 404);

        $now = $this->visitorNow($request);
        abort_unless($this->isUnlocked($day, $now), 403, 'This door is not open yet.');

        return response()
            ->view('games.play', ['game' => $this->gameForDay($day)])
            ->header('Cache-Control', 'private, no-store');
    }

    private function gameForDay(int $day): array
    {
        $index = $day - 1;
        $difficulty = $index / 30;
        $theme = self::THEMES[$index % count(self::THEMES)];
        $type = self::TYPES[$index % count(self::TYPES)];

        $game = [
            'day' => $day,
            'year' => config('advent.year'),
            'type' => $type,
            'title' => match ($type) {
                'catch' => $theme['name'].' Catch',
                'pop' => $theme['name'].' Pop',
                'memory' => 'Memory Match',
                'sequence' => 'Santa Says',
                'timing' => 'Perfect Timing',
                'count' => 'Count the '.$theme['name'].'s',
            },
            'good' => $theme['good'],
            'bad' => $theme['bad'],
        ];

        return $game + match ($type) {
            'catch' => [
                'goal' => 12 + (int) round($difficulty * 14),
                'duration' => 30,
                'speed' => 140 + $difficulty * 130,
                'spawnRate' => 0.85 - $difficulty * 0.4,
                'lives' => 3,
            ],
            'pop' => [
                'goal' => 10 + (int) round($difficulty * 10),
                'duration' => 25,
                'interval' => 700 - $difficulty * 300,
                'life' => 1000 - $difficulty * 400,
                'badChance' => 0.2 + $difficulty * 0.15,
                'lives' => 3,
            ],
            'memory' => [
                'pairs' => 4 + (int) round($difficulty * 4),
                'duration' => 25 + (4 + (int) round($difficulty * 4)) * 5,
            ],
            'sequence' => [
                'goal' => 3 + (int) round($difficulty * 6),
                'interval' => 650 - $difficulty * 300,
            ],
            'timing' => [
                'goal' => 3 + (int) round($difficulty * 3),
                'speed' => 70 + $difficulty * 100,
                'zone' => 26 - $difficulty * 12,
                'lives' => 3,
            ],
            'count' => [
                'goal' => 3 + (int) round($difficulty * 3),
                'maxCount' => 3 + (int) round($difficulty * 6),
                'showTime' => 2800 - $difficulty * 1200,
                'lives' => 3,
            ],
        };
    }
}