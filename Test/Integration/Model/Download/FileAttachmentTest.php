<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Integration\Model\Download;

use Hryvinskyi\DocumentExport\Api\Download\FileAttachmentFactoryInterface;
use Laminas\Http\Header\HeaderInterface;
use Magento\Framework\App\Response\HttpInterface;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * The attachment factory the container gives makes a response that sends a file's bytes as a private download:
 * never kept by a browser or a proxy, never sniffed as another type, its length the file's size and its name given
 * in both of the forms a browser reads
 */
class FileAttachmentTest extends TestCase
{
    /**
     * @var string the file sent, removed after the test
     */
    private string $path = '';

    protected function tearDown(): void
    {
        if ($this->path !== '' && is_file($this->path)) {
            unlink($this->path);
        }
    }

    public function testTheContainersFactoryMakesAResponseThatSendsTheFileAsAPrivateDownload(): void
    {
        $bytes = "id,name\r\n1,Ада\r\n" . str_repeat('x', 3 * 1048576);
        $path = tempnam(sys_get_temp_dir(), 'attachment');
        self::assertIsString($path);
        $this->path = $path;
        file_put_contents($path, $bytes);
        $factory = Bootstrap::getObjectManager()->get(FileAttachmentFactoryInterface::class);
        self::assertInstanceOf(FileAttachmentFactoryInterface::class, $factory);

        $response = $factory->create($path, 'export 2026.csv', 'text/csv; charset=UTF-8');

        self::assertInstanceOf(HttpInterface::class, $response);
        self::assertSame(
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="export 2026.csv"; filename*=UTF-8\'\'export%202026.csv',
                'Content-Length' => (string) strlen($bytes),
                'Pragma' => 'no-cache',
                'X-Content-Type-Options' => 'nosniff',
            ],
            $this->headers($response, [
                'Content-Type',
                'Content-Disposition',
                'Content-Length',
                'Pragma',
                'X-Content-Type-Options',
            ])
        );
        self::assertSame(
            ['max-age=0', 'must-revalidate', 'no-cache', 'no-store'],
            $this->directives($this->headers($response, ['Cache-Control'])['Cache-Control']),
            'No browser or proxy keeps the download; the order of the directives carries no meaning.'
        );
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

    /**
     * The directives of a `Cache-Control` value, sorted
     *
     * @param string $value
     * @return list<string>
     */
    private function directives(string $value): array
    {
        $directives = array_map('trim', explode(',', $value));
        sort($directives);

        return $directives;
    }
}
