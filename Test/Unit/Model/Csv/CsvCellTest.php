<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Csv;

use Hryvinskyi\DocumentExport\Model\Csv\CsvCell;
use Hryvinskyi\DocumentExport\Model\Csv\FormulaGuard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A CSV field is its guarded value, quoted as RFC 4180 says
 */
class CsvCellTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function values(): array
    {
        return [
            'a comma inside' => ['red, green', '"red, green"'],
            'a semicolon inside' => ['a;b', '"a;b"'],
            'a tab inside' => ["a\tb", "\"a\tb\""],
            'a quote inside' => ['say "hi"', '"say ""hi"""'],
            'a carriage return inside' => ["one\rtwo", "\"one\rtwo\""],
            'a line feed inside' => ["one\ntwo", "\"one\ntwo\""],
            'a plain value' => ['Mozilla/5.0 (X11)', 'Mozilla/5.0 (X11)'],
            'a formula, guarded before it is quoted' => [
                '=HYPERLINK("http://x.test/?a=1,2","go")',
                '"\'=HYPERLINK(""http://x.test/?a=1,2"",""go"")"',
            ],
        ];
    }

    #[DataProvider('values')]
    public function testTheFieldOfAValue(string $value, string $expected): void
    {
        self::assertSame($expected, (new CsvCell(new FormulaGuard()))->format($value));
    }
}
