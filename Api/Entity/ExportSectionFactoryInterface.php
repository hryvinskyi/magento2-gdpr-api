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
 * Creates the sections an exporter returns
 *
 * @api
 */
interface ExportSectionFactoryInterface
{
    /**
     * Create a section
     *
     * @param string $code Code of the section, unique within one export
     * @param Phrase $label Title of the section, for people
     * @param array<mixed> $records Flat records: each one a map of column names to scalars or null
     * @return ExportSectionInterface
     * @throws \InvalidArgumentException When the code is outside the code grammar or a record is not flat
     */
    public function create(string $code, Phrase $label, array $records): ExportSectionInterface;
}
