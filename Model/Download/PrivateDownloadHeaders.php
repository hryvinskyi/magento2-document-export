<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Download;

/**
 * The headers of a private download, whatever its body comes from
 *
 * A download of a store's data is an attachment that no browser or proxy keeps (`Cache-Control: no-store`, with
 * `Pragma` and an `Expires` in the past for older caches), that is never sniffed as another type, and whose name is
 * the safe disposition of the name given. Its `Content-Length` is sent when the length is known and left out when
 * it is not, rather than sent wrong.
 */
class PrivateDownloadHeaders
{
    private const NO_STORE = 'no-store, no-cache, must-revalidate, max-age=0';
    private const LONG_EXPIRED = 'Thu, 01 Jan 1970 00:00:00 GMT';

    /**
     * @param ContentDisposition $disposition
     */
    public function __construct(private readonly ContentDisposition $disposition)
    {
    }

    /**
     * The headers by name, for a body of the length
     *
     * @param string $downloadName the name the browser saves the body under
     * @param string $contentType the `Content-Type` header's value
     * @param int|null $length the body's length in bytes, null when it is not known
     * @return array<string, string>
     */
    public function headers(string $downloadName, string $contentType, ?int $length): array
    {
        $headers = [
            'Content-Type' => $contentType,
            'Content-Disposition' => $this->disposition->attachment($downloadName),
            'Cache-Control' => self::NO_STORE,
            'Pragma' => 'no-cache',
            'Expires' => self::LONG_EXPIRED,
            'X-Content-Type-Options' => 'nosniff',
        ];
        if ($length !== null) {
            $headers['Content-Length'] = (string) $length;
        }

        return $headers;
    }
}
