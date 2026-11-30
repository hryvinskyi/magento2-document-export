<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Integration\Model\Download;

use Hryvinskyi\DocumentExport\Api\Download\ContentAttachmentFactoryInterface;
use Laminas\Http\Header\HeaderInterface;
use Magento\Framework\App\Response\HttpInterface;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * The content attachment factory the container gives makes a response that sends bytes made in memory as a
 * private download, with the headers of every private download
 */
class ContentAttachmentTest extends TestCase
{
    public function testTheContainersFactoryMakesAResponseThatSendsTheBytesAsAPrivateDownload(): void
    {
        $bytes = "%PDF-1.4\n" . str_repeat("Ада\x00\xFF", 100);
        $factory = Bootstrap::getObjectManager()->get(ContentAttachmentFactoryInterface::class);
        self::assertInstanceOf(ContentAttachmentFactoryInterface::class, $factory);

        $response = $factory->create($bytes, 'summary 2026.pdf', 'application/pdf');

        self::assertInstanceOf(HttpInterface::class, $response);
        self::assertSame(
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="summary 2026.pdf"; '
                    . 'filename*=UTF-8\'\'summary%202026.pdf',
                'Content-Length' => (string) strlen($bytes),
                'Pragma' => 'no-cache',
                'Expires' => 'Thu, 01 Jan 1970 00:00:00 GMT',
                'X-Content-Type-Options' => 'nosniff',
            ],
            $this->headers($response, [
                'Content-Type',
                'Content-Disposition',
                'Content-Length',
                'Pragma',
                'Expires',
                'X-Content-Type-Options',
            ])
        );
        $cacheControl = array_map('trim', explode(',', $this->headers($response, ['Cache-Control'])['Cache-Control']));
        sort($cacheControl);
        self::assertSame(['max-age=0', 'must-revalidate', 'no-cache', 'no-store'], $cacheControl);
        ob_start();
        try {
            $response->sendResponse();
        } finally {
            $sent = (string) ob_get_clean();
        }
        self::assertSame($bytes, $sent);
    }

    /**
     * The values of the named headers, by name; a header the response lacks is an empty string
     *
     * @param HttpInterface $response
     * @param list<string> $names
     * @return array<string, string>
     */
    private function headers(HttpInterface $response, array $names): array
    {
        $values = [];
        foreach ($names as $name) {
            $header = $response->getHeader($name);
            $values[$name] = $header instanceof HeaderInterface ? $header->getFieldValue() : '';
        }

        return $values;
    }
}
