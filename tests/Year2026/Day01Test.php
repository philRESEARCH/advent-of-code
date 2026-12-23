<?php

namespace AdventOfCode\Tests\Year2026;

use AdventOfCode\shared\Input;
use AdventOfCode\Year2026\Day01;
use PHPUnit\Framework\TestCase;

class Day01Test extends TestCase
{
    public function testPart1(): void
    {
        self::assertSame(186276, (new Day01()->part1(Input::example(2026, 1))));
    }

    public function testPart2(): void
    {
        self::assertSame(193050, (new Day01()->part2(Input::example(2026, 1))));
    }
}