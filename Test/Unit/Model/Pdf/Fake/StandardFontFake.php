<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Pdf\Fake;

use Hryvinskyi\DocumentExport\Model\Pdf\PdfFontsInterface;

/**
 * One of the PDF standard fonts, which needs no file and draws text as readable string operands
 */
class StandardFontFake implements PdfFontsInterface
{
    /**
     * @var int how many times the font was loaded
     */
    public int $loads = 0;

    public function unicode(): \Zend_Pdf_Resource_Font
    {
        ++$this->loads;

        return \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES);
    }
}
