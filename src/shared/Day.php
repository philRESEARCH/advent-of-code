<?php

namespace AdventOfCode\shared;

interface Day
{
    public function part1(string $input): int|string;

    public function part2(string $input): int|string;
}