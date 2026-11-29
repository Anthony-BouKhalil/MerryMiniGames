<?php

return [
    'year' => (int) (env('ADVENT_YEAR') ?: date('Y')),
    'fallback_tz' => 'UTC',
    'preview' => env('ADVENT_PREVIEW', false),
];