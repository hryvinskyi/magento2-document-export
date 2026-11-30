<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Csv;

use Hryvinskyi\DocumentExport\Api\Csv\CsvCellInterface;
use Hryvinskyi\DocumentExport\Api\Csv\FormulaGuardInterface;

/**
 * Guards a value against formula injection, then quotes it as RFC 4180 says
 *
 * The formula rule is the guard's; this class only quotes. The field is quoted, with a double quote doubled inside,
 * whenever the guarded value holds a comma, a semicolon, a tab, a double quote, a carriage return or a line feed.
 */
class CsvCell implements CsvCellInterface
{
    private const QUOTED_CHARACTERS = ",;\t\"\r\n";

    /**
     * @param FormulaGuardInterface $guard
     */
    public function __construct(private readonly FormulaGuardInterface $guard)
    {
    }

    /**
     * @inheritDoc
     */
    public function format(string $value): string
    {
        $value = $this->guard->guard($value);
        if (strpbrk($value, self::QUOTED_CHARACTERS) === false) {
            return $value;
        }

        return '"' . str_replace('"', '""', $value) . '"';
    }
}
