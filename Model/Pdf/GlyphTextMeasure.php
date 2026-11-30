<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Pdf;

/**
 * Measures a text from the advance widths of the font's glyphs
 *
 * A character the font has no glyph for counts with the width of the font's missing glyph, which is what is drawn.
 */
class GlyphTextMeasure implements TextMeasureInterface
{
    /**
     * @inheritDoc
     */
    public function width(\Zend_Pdf_Resource_Font $font, float $size, string $text): float
    {
        if ($text === '') {
            return 0.0;
        }
        $codes = [];
        foreach (mb_str_split($text, 1, 'UTF-8') as $character) {
            $codes[] = (int) mb_ord($character, 'UTF-8');
        }
        $units = 0;
        foreach ($font->widthsForGlyphs($font->glyphNumbersForCharacters($codes)) as $width) {
            $units += is_int($width) || is_float($width) ? $width : 0;
        }
        $perEm = $font->getUnitsPerEm();

        return $perEm > 0 ? $units / $perEm * $size : 0.0;
    }
}
