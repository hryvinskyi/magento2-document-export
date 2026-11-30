<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Pdf;

use Magento\Framework\App\Filesystem\DirectoryList;

/**
 * GNU FreeSerif from the platform's own library directory
 *
 * The platform ships it for its sales documents. It covers Latin, Greek and Cyrillic among others, which is what
 * the store's texts in any of its languages need, and the PDF library embeds it whole.
 */
class FreeSerifFonts implements PdfFontsInterface
{
    private const FILE = '/GnuFreeFont/FreeSerif.ttf';

    /**
     * @param DirectoryList $directories
     */
    public function __construct(private readonly DirectoryList $directories)
    {
    }

    /**
     * @inheritDoc
     */
    public function unicode(): \Zend_Pdf_Resource_Font
    {
        return \Zend_Pdf_Font::fontWithPath($this->directories->getPath(DirectoryList::LIB_INTERNAL) . self::FILE);
    }
}
