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
 * Creates the response that sends a file on the server as a private download, one per call
 *
 * The body is streamed from the file a megabyte at a time, never read into memory. The response is an attachment
 * no browser or proxy may keep (`Cache-Control: no-store, no-cache, must-revalidate, max-age=0`, `Pragma: no-cache`)
 * and that is never sniffed as another type (`X-Content-Type-Options: nosniff`); its `Content-Length` is the
 * file's size, and its name is given as a plain ASCII fallback and in full as RFC 5987 `filename*`.
 *
 * @api
 */
interface FileAttachmentFactoryInterface
{
    /**
     * A download of the file under the name, of the content type
     *
     * @param string $path the file's absolute path
     * @param string $downloadName the name the browser saves the file under; anything unsafe in it is dropped
     * @param string $contentType the `Content-Type` header's value, e.g. `text/csv; charset=UTF-8`
     * @return ResponseInterface
     * @throws \Magento\Framework\Exception\FileSystemException when the file's size cannot be read
     */
    public function create(string $path, string $downloadName, string $contentType): ResponseInterface;
}
