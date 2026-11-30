<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

/**
 * Whether a signed-in customer may use the privacy features: the one answer every page, link and action that shows
 * or offers them to a customer asks for
 *
 * The answer comes from the store the customer's account belongs to, which is the store the customer's own requests
 * are made in and refused by, whichever store the customer happens to browse.
 *
 * @api
 */
interface CustomerPrivacyAvailabilityInterface
{
    /**
     * Check whether a customer is offered the privacy features
     *
     * @param int $customerId Id of the authenticated customer
     * @return bool False when the store of the account has the features off, or there is no such account
     */
    public function isAvailable(int $customerId): bool;
}
