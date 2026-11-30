<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Pdf\Fake;

use Hryvinskyi\DocumentExport\Model\Pdf\TextMeasureInterface;

/**
 * Every character half as wide as the size, so a test knows how many fit on a line
 */
class HalfEmMeasure implements TextMeasureInterface
{
    public function width(\Zend_Pdf_Resource_Font $font, float $size, string $text): float
    {
        return mb_strlen($text, 'UTF-8') * $size / 2;
    }
}
