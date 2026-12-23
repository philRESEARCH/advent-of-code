<?php

namespace AdventOfCode\Year2026;

use AdventOfCode\shared\Day;
use AdventOfCode\shared\Parser;

final class Day01 implements Day
{

    public function part1(string $input): int
    {
        $lines = Parser::lines($input);
        $map = [];

        foreach ($lines as $number) {
            if (isset($map[$number])) {
                $map[$number] = $map[$number] + 1;
            } else {
                $map[$number] = 1;
            }
        }

        arsort($map);
        $map = array_keys($map);

        return $map[0] * $map[1] * $map[2];
    }

    public function part2(string $input): int
    {
        $lines = Parser::lines($input);
        $map = [];

        foreach ($lines as $number) {
            if (isset($map[$number])) {
                $map[$number] = $map[$number] + 1;
            } else {
                $map[$number] = 1;
            }
        }

        asort($map);
        $map = array_keys($map);

        return $map[0] * $map[1] * $map[2];
    }
}