<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Csv;

use Hryvinskyi\DocumentExport\Model\Csv\FormulaGuard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A value a spreadsheet could read as a formula, whole or after a separator, gets one leading `'` and no quotes
 */
class FormulaGuardTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function values(): array
    {
        return [
            'an equals sign' => ['=1+2', "'=1+2"],
            'a plus sign' => ['+1+2', "'+1+2"],
            'a minus sign' => ['-1+2', "'-1+2"],
            'an at sign' => ['@SUM(A1)', "'@SUM(A1)"],
            'a tab' => ["\t=1", "'\t=1"],
            'a carriage return' => ["\r=1", "'\r=1"],
            'a formula after a semicolon' => ["x;=cmd|'/C calc'!A0", "'x;=cmd|'/C calc'!A0"],
            'a formula after a tab' => ["x\t+1", "'x\t+1"],
            'a formula after a line feed' => ["x\n-1", "'x\n-1"],
            'a formula after a carriage return' => ["x\r@a", "'x\r@a"],
            'a formula with quotes and a comma, left unquoted' => [
                '=HYPERLINK("http://x.test/?a=1,2","go")',
                '\'=HYPERLINK("http://x.test/?a=1,2","go")',
            ],
            'a separator with no formula after it' => ['a;b', 'a;b'],
            'a sign that does not lead' => ['/women.html?x=-1', '/women.html?x=-1'],
            'an empty value' => ['', ''],
            'a plain value' => ['Mozilla/5.0 (X11)', 'Mozilla/5.0 (X11)'],
        ];
    }

    #[DataProvider('values')]
    public function testTheValueAsItIsSafeInACell(string $value, string $expected): void
    {
        self::assertSame($expected, (new FormulaGuard())->guard($value));
    }
}
