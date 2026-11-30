<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Pdf;

/**
 * Delegates to the factory the platform generates for the PDF library's document
 */
class ZendPdfDocumentFactoryAdapter implements PdfDocumentFactoryInterface
{
    /**
     * @param \Zend_PdfFactory $generated
     */
    public function __construct(private readonly \Zend_PdfFactory $generated)
    {
    }

    /**
     * @inheritDoc
     */
    public function create(): \Zend_Pdf
    {
        return $this->generated->create();
    }
}
