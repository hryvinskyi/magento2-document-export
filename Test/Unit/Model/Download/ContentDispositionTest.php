<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Download;

use Hryvinskyi\DocumentExport\Model\Download\ContentDisposition;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A download's file name reaches the browser as an attachment in two forms: a plain ASCII quoted name for every
 * client, and the full name in RFC 5987 encoding; nothing in the name can close the quotes, name a directory or end
 * the header
 */
class ContentDispositionTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function names(): array
    {
        return [
            'a plain name is kept in both forms' => [
                'export 2026.csv',
                'attachment; filename="export 2026.csv"; filename*=UTF-8\'\'export%202026.csv',
            ],
            'quotes and backslashes, which would close the quoted name, are dropped' => [
                'a"b\\c.csv',
                'attachment; filename="abc.csv"; filename*=UTF-8\'\'abc.csv',
            ],
            'slashes, which would name a directory, are dropped' => [
                '../etc/passwd',
                'attachment; filename="..etcpasswd"; filename*=UTF-8\'\'..etcpasswd',
            ],
            'line breaks and control characters, which would end the header, are dropped' => [
                "a\r\nSet-Cookie: x\t\x07.csv",
                'attachment; filename="aSet-Cookie: x.csv"; filename*=UTF-8\'\'aSet-Cookie%3A%20x.csv',
            ],
            'a character beyond ASCII is an underscore in the plain name and encoded in the full one' => [
                'звіт.pdf',
                'attachment; filename="____.pdf"; filename*=UTF-8\'\'%D0%B7%D0%B2%D1%96%D1%82.pdf',
            ],
            'bytes that are no UTF-8 are replaced before the name is encoded' => [
                "caf\xE9.csv",
                'attachment; filename="caf?.csv"; filename*=UTF-8\'\'caf%3F.csv',
            ],
        ];
    }

    #[DataProvider('names')]
    public function testTheDispositionOfAFileName(string $fileName, string $expected): void
    {
        self::assertSame($expected, (new ContentDisposition())->attachment($fileName));
    }
}
