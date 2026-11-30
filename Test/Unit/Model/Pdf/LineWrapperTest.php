<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Pdf;

use Hryvinskyi\DocumentExport\Model\Pdf\LineWrapper;
use PHPUnit\Framework\TestCase;

/**
 * Breaking a text into the lines of a column: words filled greedily, long words cut, line breaks kept, and the
 * text cleaned of everything that is not a character
 */
class LineWrapperTest extends TestCase
{
    public function testATextThatFitsStaysOnOneLine(): void
    {
        self::assertSame(['We ship worldwide'], $this->wrap('We ship worldwide', 20));
    }

    public function testWordsGoOntoALineWhileItIsWideEnough(): void
    {
        self::assertSame(
            ['Shipping options', 'make the shop work.'],
            $this->wrap('Shipping options make the shop work.', 19)
        );
    }

    public function testAWordWiderThanTheColumnIsCutBetweenCharacters(): void
    {
        self::assertSame(
            ['On', '/bags/field-', 'satchel.html', 'today'],
            $this->wrap('On /bags/field-satchel.html today', 12)
        );
    }

    public function testALineBreakStartsANewLineAndAnEmptyLineStays(): void
    {
        self::assertSame(['First', '', 'Second', 'Third'], $this->wrap("First\r\n\nSecond\rThird", 20));
    }

    public function testControlCharactersAreDroppedAndATabIsASpace(): void
    {
        self::assertSame(['one two three'], $this->wrap("one\ttwo \x07three\x1b", 30));
    }

    public function testBytesThatAreNoUtf8AreReplaced(): void
    {
        $lines = $this->wrap("caf\xe9 au lait", 30);

        self::assertCount(1, $lines);
        self::assertTrue(mb_check_encoding($lines[0], 'UTF-8'));
        self::assertStringEndsWith(' au lait', $lines[0]);
    }

    public function testCharactersOfAnyScriptAreCountedOneByOne(): void
    {
        self::assertSame(['Χρησιμοποιούμε', 'labels'], $this->wrap('Χρησιμοποιούμε labels', 15));
    }

    public function testAnEmptyTextIsOneEmptyLine(): void
    {
        self::assertSame([''], $this->wrap('', 10));
    }

    /**
     * Wrap with every character one unit wide
     *
     * @param string $text
     * @param int $width
     * @return list<string>
     */
    private function wrap(string $text, int $width): array
    {
        return (new LineWrapper())->wrap(
            $text,
            (float) $width,
            static fn (string $line): float => (float) mb_strlen($line, 'UTF-8')
        );
    }
}
