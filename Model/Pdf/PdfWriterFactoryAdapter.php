<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Pdf;

use Hryvinskyi\DocumentExport\Api\Pdf\PdfWriterFactoryInterface;
use Hryvinskyi\DocumentExport\Api\Pdf\PdfWriterInterface;
use Hryvinskyi\DocumentExport\Api\Pdf\PdfWriterInterfaceFactory;

/**
 * Delegates to the factory the platform generates for the writer contract, which builds the bound writer anew
 */
class PdfWriterFactoryAdapter implements PdfWriterFactoryInterface
{
    /**
     * @param PdfWriterInterfaceFactory $generated
     */
    public function __construct(private readonly PdfWriterInterfaceFactory $generated)
    {
    }

    /**
     * @inheritDoc
     */
    public function create(): PdfWriterInterface
    {
        return $this->generated->create();
    }
}
