<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Csv;

use Hryvinskyi\DocumentExport\Api\Csv\CsvCellInterface;
use Hryvinskyi\DocumentExport\Api\Csv\CsvLineInterface;

/**
 * Joins the fields of one line by commas, every value through the cell, and ends the line with CRLF
 */
class CsvLine implements CsvLineInterface
{
    /**
     * @param CsvCellInterface $cell
     */
    public function __construct(private readonly CsvCellInterface $cell)
    {
    }

    /**
     * @inheritDoc
     */
    public function line(array $cells): string
    {
        return implode(',', array_map($this->cell->format(...), $cells)) . "\r\n";
    }
}
