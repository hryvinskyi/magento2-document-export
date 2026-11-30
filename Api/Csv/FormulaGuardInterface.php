<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Api\Csv;

/**
 * Makes one value safe to put into a spreadsheet cell when another writer quotes the field
 *
 * Use it where the CSV writer is not this module's, such as a writer that quotes every field itself; where it is,
 * `CsvCellInterface` and `CsvLineInterface` already apply it.
 *
 * @api
 */
interface FormulaGuardInterface
{
    /**
     * The value with one leading `'` when a spreadsheet could read it, or a part of it, as a formula
     *
     * A value is a formula when it starts with `=`, `+`, `-`, `@`, a tab or a carriage return, or when a part of it
     * after a semicolon, a tab, a carriage return or a line feed starts with `=`, `+`, `-` or `@`. Any other value is
     * returned as it is. The value is never quoted.
     *
     * @param string $value
     * @return string
     */
    public function guard(string $value): string;
}
