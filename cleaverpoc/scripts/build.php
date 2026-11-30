<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$contentDirectory = $root.'/resources/content/generated';
$year = getenv('ADVENT_YEAR') ?: date('Y');

if (! ctype_digit((string) $year) || (int) $year < 1) {
    fwrite(STDERR, "ADVENT_YEAR must be a positive year.\n");
    exit(1);
}

$preview = filter_var(getenv('ADVENT_PREVIEW') ?: 'false', FILTER_VALIDATE_BOOLEAN);
$basePath = trim(getenv('SITE_BASE_PATH') ?: '', '/');

if ($basePath !== '' && preg_match('/^[A-Za-z0-9._~-]+(?:\/[A-Za-z0-9._~-]+)*$/D', $basePath) !== 1) {
    fwrite(STDERR, "SITE_BASE_PATH must contain only URL path segments.\n");
    exit(1);
}

$baseHref = '/'.($basePath === '' ? '' : $basePath.'/');

if (! is_dir($contentDirectory) && ! mkdir($contentDirectory, 0755, true) && ! is_dir($contentDirectory)) {
    throw new RuntimeException("Unable to create generated content directory: {$contentDirectory}");
}

$writeJson = static function (string $filename, array $content) use ($contentDirectory): void {
    $json = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

    if (file_put_contents($contentDirectory.'/'.$filename, $json."\n") === false) {
        throw new RuntimeException("Unable to write generated content: {$filename}");
    }
};

$writeJson('calendar.json', [
    'view' => 'advent.index',
    'path' => '/',
    'title' => '31 Days of Christmas Games',
    'baseHref' => $baseHref,
    'year' => (int) $year,
    'preview' => $preview,
    'doors' => array_map(static fn (int $day): array => ['day' => $day], range(1, 31)),
]);

$themes = [
    ['name' => 'Gift', 'good' => '🎁', 'bad' => '🪨'],
    ['name' => 'Cookie', 'good' => '🍪', 'bad' => '🥦'],
    ['name' => 'Elf', 'good' => '🧝', 'bad' => '🔥'],
    ['name' => 'Star', 'good' => '⭐', 'bad' => '☄️'],
    ['name' => 'Snowflake', 'good' => '❄️', 'bad' => '🔥'],
    ['name' => 'Candy', 'good' => '🍬', 'bad' => '🪨'],
    ['name' => 'Bell', 'good' => '🔔', 'bad' => '🪨'],
    ['name' => 'Tree', 'good' => '🎄', 'bad' => '🔥'],
];
$types = ['catch', 'pop', 'memory', 'sequence', 'timing', 'count'];

foreach (range(1, 31) as $day) {
    $index = $day - 1;
    $difficulty = $index / 30;
    $theme = $themes[$index % count($themes)];
    $type = $types[$index % count($types)];
    $title = match ($type) {
        'catch' => $theme['name'].' Catch',
        'pop' => $theme['name'].' Pop',
        'memory' => 'Memory Match',
        'sequence' => 'Santa Says',
        'timing' => 'Perfect Timing',
        'count' => 'Count the '.$theme['name'].'s',
    };

    $game = [
        'day' => $day,
        'year' => (int) $year,
        'type' => $type,
        'title' => $title,
        'good' => $theme['good'],
        'bad' => $theme['bad'],
    ] + match ($type) {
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

    $writeJson(sprintf('game-%02d.json', $day), [
        'view' => 'games.play',
        'path' => '/games/'.$day,
        'title' => 'Day '.$day.': '.$title,
        'baseHref' => $baseHref,
        'game' => $game,
    ]);
}

if (file_put_contents($root.'/mix-manifest.json', "{}\n") === false) {
    throw new RuntimeException('Unable to write Cleaver mix manifest.');
}

$process = proc_open(
    [PHP_BINARY, $root.'/cleaver', 'build'],
    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
    $pipes,
    $root,
);

if (! is_resource($process)) {
    throw new RuntimeException('Unable to start Cleaver. Run composer install first.');
}

fclose($pipes[0]);
$stdout = stream_get_contents($pipes[1]);
$stderr = stream_get_contents($pipes[2]);
fclose($pipes[1]);
fclose($pipes[2]);
$exitCode = proc_close($process);

fwrite($exitCode === 0 ? STDOUT : STDERR, $stdout.$stderr);

if ($exitCode !== 0) {
    exit($exitCode);
}

$copyDirectory = static function (string $source, string $destination) use (&$copyDirectory): void {
    if (! is_dir($destination) && ! mkdir($destination, 0755, true) && ! is_dir($destination)) {
        throw new RuntimeException("Unable to create asset directory: {$destination}");
    }

    foreach (new DirectoryIterator($source) as $item) {
        if ($item->isDot()) {
            continue;
        }

        $sourcePath = $item->getPathname();
        $destinationPath = $destination.'/'.$item->getFilename();

        if ($item->isDir()) {
            $copyDirectory($sourcePath, $destinationPath);
        } elseif (! copy($sourcePath, $destinationPath)) {
            throw new RuntimeException("Unable to copy asset: {$sourcePath}");
        }
    }
};

$copyDirectory($root.'/resources/assets', $root.'/dist/assets');