<?php

namespace App\Tests\Enum;

use PHPUnit\Framework\TestCase;

abstract class AbstractEnumTest extends TestCase
{
    abstract protected function getEnumClass(): string;
    abstract protected function getExpectedCases(): array;

    public function testCasesDefinitionIsCorrect()
    {
        $enum = $this->getEnumClass();
        $expected = $this->getExpectedCases();

        $actual = [];
        foreach ($enum::cases() as $case) {
            $actual[$case->name] = $case->value;
        }

        $this->assertSame($expected, $actual);
    }
}