<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Download;

/**
 * The `Content-Disposition` of an attachment, from a file name that may hold anything
 *
 * The name is made safe first: bytes that are no UTF-8 are replaced, and control characters (which would end the
 * header), double quotes and backslashes (which would close the quoted name) and slashes (which would name a
 * directory) are dropped. It is then given twice, as RFC 6266 says: `filename`, a quoted name in plain ASCII where
 * every other character is an underscore, for clients that read nothing else; and `filename*`, the whole name in
 * UTF-8, percent-encoded as RFC 5987 says, which a current browser prefers.
 */
class ContentDisposition
{
    private const ENCODING = 'UTF-8';
    private const UNSAFE = '/[\x{0000}-\x{001F}\x{007F}-\x{009F}"\\\\\/]/u';
    private const BEYOND_ASCII = '/[^\x{0020}-\x{007E}]/u';

    /**
     * The header's value for a download saved under the name
     *
     * @param string $fileName
     * @return string
     */
    public function attachment(string $fileName): string
    {
        $name = (string) preg_replace(self::UNSAFE, '', mb_scrub($fileName, self::ENCODING));
        $ascii = (string) preg_replace(self::BEYOND_ASCII, '_', $name);

        return 'attachment; filename="' . $ascii . '"; filename*=UTF-8\'\'' . rawurlencode($name);
    }
}
