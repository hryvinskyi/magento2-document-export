<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Api\Download;

use Magento\Framework\App\ResponseInterface;

/**
 * Creates the response that sends bytes made in memory as a private download, one per call
 *
 * It carries the headers of FileAttachmentFactoryInterface's downloads: an attachment no browser or proxy may keep
 * (`Cache-Control: no-store, no-cache, must-revalidate, max-age=0`, `Pragma: no-cache`, an `Expires` in the past),
 * never sniffed as another type (`X-Content-Type-Options: nosniff`), its `Content-Length` the length of the bytes,
 * and its name given as a plain ASCII fallback and in full as RFC 5987 `filename*`. For a body too large to hold in
 * memory, write it to a file and use FileAttachmentFactoryInterface.
 *
 * @api
 */
interface ContentAttachmentFactoryInterface
{
    /**
     * A download of the bytes under the name, of the content type
     *
     * @param string $content the body
     * @param string $downloadName the name the browser saves the body under; anything unsafe in it is dropped
     * @param string $contentType the `Content-Type` header's value, e.g. `application/pdf`
     * @return ResponseInterface
     */
    public function create(string $content, string $downloadName, string $contentType): ResponseInterface;
}
