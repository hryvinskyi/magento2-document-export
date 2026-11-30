<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Csv;

use Hryvinskyi\DocumentExport\Model\Csv\CsvCell;
use Hryvinskyi\DocumentExport\Model\Csv\CsvLine;
use Hryvinskyi\DocumentExport\Model\Csv\FormulaGuard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A line is its fields, each passed through the cell, joined by commas and ended by CRLF
 */
class CsvLineTest extends TestCase
{
    /**
     * @return array<string, array{list<string>, string}>
     */
    public static function lines(): array
    {
        return [
            'an empty last field keeps its column' => [['a', '=b', 'c,d', ''], "a,'=b,\"c,d\",\r\n"],
            'a formula, a comma, quotes and a plain field' => [
                ['=SUM(A1)', 'a,b', '"q"', 'plain'],
                "'=SUM(A1),\"a,b\",\"\"\"q\"\"\",plain\r\n",
            ],
        ];
    }

    /**
     * @param list<string> $cells
     * @param string $expected
     */
    #[DataProvider('lines')]
    public function testTheFieldsAreJoinedByCommasAndTheLineEndsWithCrLf(array $cells, string $expected): void
    {
        self::assertSame($expected, (new CsvLine(new CsvCell(new FormulaGuard())))->line($cells));
    }

    public function testNoValuesIsAnEmptyLine(): void
    {
        self::assertSame("\r\n", (new CsvLine(new CsvCell(new FormulaGuard())))->line([]));
    }
}
