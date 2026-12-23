<?php

namespace AdventOfCode\shared;

final class Parser
{
    /** @return list<string> */
    public static function lines(string $input): array
    {
        return preg_split('/\R/', trim($input));
    }

    /** @return list<int> */
    public static function ints(string $line): array
    {
        preg_match_all('/[+-]?\d+/', $line, $matches);

        return array_map(intval(...), $matches);
    }
}