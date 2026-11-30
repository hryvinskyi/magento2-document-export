<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Pdf;

use Hryvinskyi\DocumentExport\Model\Pdf\GlyphTextMeasure;
use PHPUnit\Framework\TestCase;

/**
 * Measuring a text by the advance widths of the font's glyphs
 */
class GlyphTextMeasureTest extends TestCase
{
    public function testAnEmptyTextHasNoWidth(): void
    {
        self::assertSame(0.0, (new GlyphTextMeasure())->width($this->font(), 10.0, ''));
    }

    public function testTheWidthIsTheSumOfTheGlyphsAtTheSize(): void
    {
        $measure = new GlyphTextMeasure();
        $font = $this->font();

        $one = $measure->width($font, 10.0, 'M');

        self::assertGreaterThan(0.0, $one);
        self::assertEqualsWithDelta(2 * $one, $measure->width($font, 10.0, 'MM'), 0.0001);
        self::assertEqualsWithDelta(2 * $one, $measure->width($font, 20.0, 'M'), 0.0001);
        self::assertLessThan($one, $measure->width($font, 10.0, 'i'));
    }

    private function font(): \Zend_Pdf_Resource_Font
    {
        return \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES);
    }
}
