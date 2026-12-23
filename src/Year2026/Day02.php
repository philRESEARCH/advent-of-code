<?php

namespace AdventOfCode\Year2026;

use AdventOfCode\shared\Day;

class Day02 implements Day
{

    public function part1(string $input): int
    {
        // r > o > y > g > b > v
        $waypoints = array("r" => 1, "o" => 2, "y" => 3, "g" => 4, "b" => 5, "v" => 6);
        $currentIndex = 1;
        $program = str_split($input);

        return array_reduce(
            $program,
            function ($acc, $destination) use (&$currentIndex, &$waypoints) {
                $destIndex = $waypoints[$destination];
                if ($destIndex > $currentIndex) {
                    $steps = $destIndex - $currentIndex;
                } else {
                    $steps = 6 - $currentIndex + $destIndex;
                }

                $currentIndex = $destIndex;
                return $acc + $steps;
            },
            0
        );
    }

    public function part2(string $input): int
    {
        return 0;
    }
}