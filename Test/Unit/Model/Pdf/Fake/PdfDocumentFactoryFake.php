<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Pdf\Fake;

use Hryvinskyi\DocumentExport\Model\Pdf\PdfDocumentFactoryInterface;

/**
 * A new library document per call, as the container's factory would give
 */
class PdfDocumentFactoryFake implements PdfDocumentFactoryInterface
{
    public function create(): \Zend_Pdf
    {
        return new \Zend_Pdf();
    }
}
