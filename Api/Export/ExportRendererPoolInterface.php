<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Export;

use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Every export format the installed modules contribute
 *
 * @api
 */
interface ExportRendererPoolInterface
{
    /**
     * Get every format, in the order they are configured
     *
     * @return list<ExportRendererInterface>
     */
    public function all(): array;

    /**
     * Get one format
     *
     * @param string $code Format code
     * @return ExportRendererInterface
     * @throws NoSuchEntityException When no installed module contributes the format
     */
    public function get(string $code): ExportRendererInterface;
}
