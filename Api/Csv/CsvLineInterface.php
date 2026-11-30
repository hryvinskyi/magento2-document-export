<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Api\Csv;

/**
 * Writes one CSV line: its fields, each made safe for a spreadsheet, separated by commas
 *
 * @api
 */
interface CsvLineInterface
{
    /**
     * The line of the values, in their order, ended by a carriage return and a line feed
     *
     * @param list<string> $cells
     * @return string
     */
    public function line(array $cells): string;
}
