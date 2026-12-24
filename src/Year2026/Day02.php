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
        $waypoints = array("r" => 7, "o" => 2, "y" => 3, "g" => 4, "b" => 5, "v" => 6);
        $program = str_split($input);

        usort($program, function($v1, $v2) use (&$waypoints){
            $v1index = $waypoints[$v1];
            $v2index = $waypoints[$v2];

            if ($v1index == $v2index){
                return 0;
            }
            return ($v1index > $v2index) ? -1 : 1;
        });

        return $this->part1(implode($program));
    }
}