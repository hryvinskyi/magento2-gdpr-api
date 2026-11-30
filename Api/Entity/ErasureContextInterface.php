<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Entity;

/**
 * The request a deletion runs for
 *
 * @api
 */
interface ErasureContextInterface
{
    /**
     * Get the public id of the request
     *
     * @return string
     */
    public function getRequestId(): string;
}
