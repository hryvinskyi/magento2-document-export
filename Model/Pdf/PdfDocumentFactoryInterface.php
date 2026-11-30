<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Pdf;

/**
 * Creates an empty PDF document, one per call
 */
interface PdfDocumentFactoryInterface
{
    /**
     * A new document without pages
     *
     * @return \Zend_Pdf
     */
    public function create(): \Zend_Pdf;
}
