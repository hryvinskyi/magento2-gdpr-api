<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

/**
 * How long a website lets a request the subject made wait, as requests are scheduled with it
 *
 * A page that tells a shopper the delay asks here, so it tells the delay a request actually gets.
 *
 * @api
 */
interface RequestTimingsInterface
{
    /**
     * Get the delay before an erase or an anonymise request the subject made may run
     *
     * @param int $websiteId
     * @return int Whole minutes, 0 to 10080: a stored value outside that range is read as its nearest end
     */
    public function destructiveDelayMinutes(int $websiteId): int;
}
