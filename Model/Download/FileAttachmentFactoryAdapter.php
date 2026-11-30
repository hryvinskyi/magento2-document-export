<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Download;

use Hryvinskyi\DocumentExport\Api\Download\FileAttachmentFactoryInterface;
use Magento\Framework\App\ResponseInterface;

/**
 * Delegates to the factory the platform generates for the streamed attachment
 */
class FileAttachmentFactoryAdapter implements FileAttachmentFactoryInterface
{
    /**
     * @param FileAttachmentFactory $generated
     */
    public function __construct(private readonly FileAttachmentFactory $generated)
    {
    }

    /**
     * @inheritDoc
     */
    public function create(string $path, string $downloadName, string $contentType): ResponseInterface
    {
        return $this->generated->create([
            'path' => $path,
            'downloadName' => $downloadName,
            'contentType' => $contentType,
        ]);
    }
}
