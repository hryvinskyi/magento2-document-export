<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Api\Pdf;

/**
 * Creates a writer for one new document, one per call
 *
 * @api
 */
interface PdfWriterFactoryInterface
{
    /**
     * A writer that has drawn nothing yet
     *
     * @return PdfWriterInterface
     */
    public function create(): PdfWriterInterface;
}
