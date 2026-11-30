<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\ActionLogEntryInterface;

/**
 * Writes the privacy action log
 *
 * The log is append-only: nothing can change or remove an entry once it is written.
 *
 * @api
 */
interface ActionLogInterface
{
    /**
     * Add an entry to the log
     *
     * @param ActionLogEntryInterface $entry
     * @return void
     */
    public function append(ActionLogEntryInterface $entry): void;
}
