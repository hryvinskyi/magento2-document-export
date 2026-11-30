<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Download;

use Hryvinskyi\DocumentExport\Api\Download\ContentAttachmentFactoryInterface;
use Magento\Framework\App\ResponseInterface;

/**
 * Delegates to the factory the platform generates for the in-memory attachment
 */
class ContentAttachmentFactoryAdapter implements ContentAttachmentFactoryInterface
{
    /**
     * @param ContentAttachmentFactory $generated
     */
    public function __construct(private readonly ContentAttachmentFactory $generated)
    {
    }

    /**
     * @inheritDoc
     */
    public function create(string $content, string $downloadName, string $contentType): ResponseInterface
    {
        return $this->generated->create([
            'content' => $content,
            'downloadName' => $downloadName,
            'contentType' => $contentType,
        ]);
    }
}
