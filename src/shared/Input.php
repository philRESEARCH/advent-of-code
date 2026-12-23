<?php

namespace AdventOfCode\shared;

use RuntimeException;

final class Input
{

    public static function real(int $year, int $day): string
    {
        return self::read(sprintf('Year%d/%02d.txt', $year, $day));
    }

    public static function example(int $year, int $day): string
    {
        return self::read(sprintf('Year%d/%02d.example.txt', $year, $day));
    }

    private static function read(string $name): string
    {
        $file = dirname(__DIR__, 2) . '/inputs/' . $name;

        if (!is_file($file)) {
            throw new RuntimeException("Kein Input gefunden: $file");
        }

        return file_get_contents($file);
    }
}