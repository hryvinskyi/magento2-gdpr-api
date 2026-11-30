<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Entity;

use Magento\Framework\Phrase;

/**
 * One table of an export: a named list of flat records
 *
 * A read-only value; it is created through the export section factory, which refuses a record that is not flat.
 *
 * @api
 */
interface ExportSectionInterface
{
    /**
     * Get the code of the section, unique within one export
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the title of the section, for people
     *
     * @return Phrase
     */
    public function getLabel(): Phrase;

    /**
     * Get the records of the section
     *
     * @return list<array<string, string|int|float|bool|null>> Flat records; every record lists its columns in the
     *     same stable order
     */
    public function getRecords(): array;
}
