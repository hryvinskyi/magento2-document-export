<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Csv;

use Hryvinskyi\DocumentExport\Api\Csv\FormulaGuardInterface;

/**
 * Prefixes a value that a spreadsheet would run as a formula with `'`, so it is shown as text
 *
 * A spreadsheet reads a value as a formula when it starts with `=`, `+`, `-`, `@`, a tab or a carriage return, and
 * one that splits a field on a semicolon, a tab or a line break reads each part as a value of its own, so a part
 * that starts with `=`, `+`, `-` or `@` is a formula as well. A value someone outside the store typed can hold any of
 * these, which is why every exported value passes through here.
 */
class FormulaGuard implements FormulaGuardInterface
{
    private const FORMULA_STARTS = ['=', '+', '-', '@', "\t", "\r"];
    private const FORMULA_AFTER_SEPARATOR = '/[;\t\r\n][=+\-@]/';

    /**
     * @inheritDoc
     */
    public function guard(string $value): string
    {
        return $this->startsFormula($value) ? "'" . $value : $value;
    }

    /**
     * Whether a spreadsheet could read the value, or a part of it after a separator, as a formula
     *
     * @param string $value
     * @return bool
     */
    private function startsFormula(string $value): bool
    {
        return ($value !== '' && in_array($value[0], self::FORMULA_STARTS, true))
            || preg_match(self::FORMULA_AFTER_SEPARATOR, $value) === 1;
    }
}
