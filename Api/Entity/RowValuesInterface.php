<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Entity;

/**
 * Reads the columns of a fetched database row as the types the schema declares
 *
 * A column is read from the text the database driver returns or from a native number. A row that is no list of
 * columns, a column the row does not hold, an empty column read as a non-empty type, and a value of another type are
 * refused with \UnexpectedValueException naming the column, never its value, so a row the code did not expect fails
 * loudly instead of being read as an empty or zero value.
 *
 * @api
 */
interface RowValuesInterface
{
    /**
     * Read a text column
     *
     * @param mixed $row A row as the database adapter fetches it
     * @param string $column
     * @return string
     * @throws \UnexpectedValueException
     */
    public function string(mixed $row, string $column): string;

    /**
     * Read a text column that may be empty
     *
     * @param mixed $row A row as the database adapter fetches it
     * @param string $column
     * @return string|null
     * @throws \UnexpectedValueException
     */
    public function nullableString(mixed $row, string $column): ?string;

    /**
     * Read a whole-number column
     *
     * @param mixed $row A row as the database adapter fetches it
     * @param string $column
     * @return int
     * @throws \UnexpectedValueException When the column holds no whole number, a fraction included
     */
    public function int(mixed $row, string $column): int;

    /**
     * Read a whole-number column that may be empty
     *
     * @param mixed $row A row as the database adapter fetches it
     * @param string $column
     * @return int|null
     * @throws \UnexpectedValueException When the column holds something but no whole number
     */
    public function nullableInt(mixed $row, string $column): ?int;

    /**
     * Read a decimal column
     *
     * @param mixed $row A row as the database adapter fetches it
     * @param string $column
     * @return float
     * @throws \UnexpectedValueException
     */
    public function float(mixed $row, string $column): float;

    /**
     * Read a decimal column that may be empty
     *
     * @param mixed $row A row as the database adapter fetches it
     * @param string $column
     * @return float|null
     * @throws \UnexpectedValueException When the column holds something but no number
     */
    public function nullableFloat(mixed $row, string $column): ?float;
}
