#!/usr/bin/env php
<?php

use AdventOfCode\Shared\Day;
use AdventOfCode\Shared\Input;

require __DIR__ . '/../vendor/autoload.php';

if ($argc !== 3) {
    fwrite(STDERR, "Aufruf: php bin/aoc <jahr> <tag>\n");
    exit(1);
}

$year = (int) $argv[1];
$day = (int) $argv[2];
$class = sprintf('AdventOfCode\\Year%d\\Day%02d', $year, $day);

if (!is_a($class, Day::class, true)) {
    fwrite(STDERR, "Keine Lösung gefunden: $class\n");
    exit(1);
}

try {
    $input = Input::real($year, $day);
} catch (RuntimeException $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}

$solution = new $class();

foreach (['part1', 'part2'] as $i => $part) {
    $start = hrtime(true);
    $result = $solution->$part($input);
    printf("Teil %d: %s  (%.2f ms)\n", $i + 1, $result, (hrtime(true) - $start) / 1e6);
}