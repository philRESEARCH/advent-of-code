<?php

namespace AdventOfCode\Tests\Year2026;

use AdventOfCode\shared\Input;
use AdventOfCode\Year2026\Day02;
use PHPUnit\Framework\TestCase;

class Day02Test extends TestCase
{
    public function testPart1(): void
    {
        self::assertSame(16, (new Day02()->part1(Input::example(2026, 2))));
    }

    public function testPart2(): void
    {
        self::assertSame(0, (new Day02()->part2(Input::example(2026, 2))));
    }
}