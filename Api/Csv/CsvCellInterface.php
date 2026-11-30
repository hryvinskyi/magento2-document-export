<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Api\Csv;

/**
 * Turns one value into one CSV field that a spreadsheet shows as text and never runs as a formula
 *
 * @api
 */
interface CsvCellInterface
{
    /**
     * The field of a value, safe from formula injection and quoted as RFC 4180 says
     *
     * A leading `'` is added when the value, or a part of it after a semicolon, tab or line break, starts like a
     * formula.
     *
     * @param string $value
     * @return string
     */
    public function format(string $value): string;
}
