<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Pdf;

/**
 * The font a document is drawn in
 *
 * It covers the scripts of every language a store may write in, and is embedded in the document, so the document
 * reads the same where the font is not installed.
 */
interface PdfFontsInterface
{
    /**
     * The font, loaded for a document
     *
     * @return \Zend_Pdf_Resource_Font
     * @throws \Zend_Pdf_Exception when the font file cannot be read
     */
    public function unicode(): \Zend_Pdf_Resource_Font;
}
