<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Download;

use Hryvinskyi\DocumentExport\Model\Download\ContentDisposition;
use Hryvinskyi\DocumentExport\Model\Download\PrivateDownloadHeaders;
use PHPUnit\Framework\TestCase;

/**
 * A private download is an attachment no browser or proxy keeps, never sniffed as another type, its length given
 * when it is known
 */
class PrivateDownloadHeadersTest extends TestCase
{
    public function testADownloadOfAKnownLengthCarriesEveryPrivateHeader(): void
    {
        self::assertSame(
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="____ 2026.pdf"; '
                    . 'filename*=UTF-8\'\'%D0%B7%D0%B2%D1%96%D1%82%202026.pdf',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => 'Thu, 01 Jan 1970 00:00:00 GMT',
                'X-Content-Type-Options' => 'nosniff',
                'Content-Length' => '1234',
            ],
            $this->headers()->headers('звіт 2026.pdf', 'application/pdf', 1234)
        );
    }

    public function testADownloadOfAnUnknownLengthSendsNoLengthRatherThanAWrongOne(): void
    {
        $headers = $this->headers()->headers('export.csv', 'text/csv; charset=UTF-8', null);

        self::assertArrayNotHasKey('Content-Length', $headers);
        self::assertSame('nosniff', $headers['X-Content-Type-Options'] ?? null);
    }

    private function headers(): PrivateDownloadHeaders
    {
        return new PrivateDownloadHeaders(new ContentDisposition());
    }
}
