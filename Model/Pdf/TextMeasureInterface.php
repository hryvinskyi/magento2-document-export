<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Pdf;

/**
 * How wide a text is drawn
 */
interface TextMeasureInterface
{
    /**
     * The width of the text drawn in the font at the size, in points
     *
     * @param \Zend_Pdf_Resource_Font $font
     * @param float $size in points
     * @param string $text UTF-8
     * @return float
     */
    public function width(\Zend_Pdf_Resource_Font $font, float $size, string $text): float;
}
