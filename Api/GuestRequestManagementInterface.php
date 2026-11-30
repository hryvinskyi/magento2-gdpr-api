<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\GuestClaimInterface;
use Hryvinskyi\GdprApi\Api\Data\RequestInterface;

/**
 * The requests a shopper without an account makes, proving control of the e-mail address through a link
 *
 * @api
 */
interface GuestRequestManagementInterface
{
    /**
     * Submit a guest's request for the data of an order's e-mail address
     *
     * The answer is the same whether or not the claim matches an order, so nobody can learn from it which orders and
     * addresses exist, and no e-mail is sent while the claim is answered: a match only adds its database writes. When
     * the claim matches, a request waiting for confirmation is created and its confirmation e-mail is queued: a cron
     * job sends it to the order's own address within minutes, with a link that lasts from the moment it is sent.
     * When the guest of that address already has an open request of the same kind, nothing more happens. When the
     * claim does not match, nothing more happens either. Once the store, input and rate checks passed and the order's
     * ownership was verified, no failure to create the request reaches the caller: it is answered like a claim that
     * does not match, and the implementation logs only the failure's class and code.
     *
     * @param \Hryvinskyi\GdprApi\Api\Data\GuestClaimInterface $claim Order number, e-mail address, and billing
     *     lastname or postcode
     * @param string $type export, erase or anonymise
     * @param int $storeId Store view the request is made in; 0 means the current store
     * @return bool Always true
     * @throws \Hryvinskyi\GdprApi\Api\Exception\TooManyAttemptsException When the client or the order number made too
     *     many attempts
     * @throws \Hryvinskyi\GdprApi\Api\Exception\InvalidRequestException When the type is unknown, or the claim lacks
     *     a valid order number, a valid e-mail address, or both the lastname and the postcode
     * @throws \Magento\Framework\Exception\LocalizedException When the store has the guest requests off
     */
    public function submit(
        GuestClaimInterface $claim,
        string $type,
        int $storeId = 0
    ): bool;

    /**
     * Confirm a guest's request with the token from its confirmation e-mail
     *
     * It works whether or not the store still has the privacy features or the guests' requests on, so a guest can
     * always finish what was started.
     *
     * @param string $requestId Public id of the request
     * @param string $token The access token from the e-mail
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The scheduled request
     * @throws \Magento\Framework\Exception\NoSuchEntityException With one message for an unknown id, a wrong token, an
     *     expired token, or a request that no longer waits for confirmation
     */
    public function confirm(string $requestId, string $token): RequestInterface;

    /**
     * Cancel a guest's request with the token from its e-mail, while it waits for confirmation or for its run
     *
     * It works whether or not the store still has the privacy features or the guests' requests on, so a guest can
     * always withdraw what was started.
     *
     * @param string $requestId Public id of the request
     * @param string $token The access token from the e-mail
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The cancelled request
     * @throws \Magento\Framework\Exception\NoSuchEntityException With one message for an unknown id, a wrong token, an
     *     expired token, or a request that can no longer be cancelled
     */
    public function cancel(string $requestId, string $token): RequestInterface;
}
