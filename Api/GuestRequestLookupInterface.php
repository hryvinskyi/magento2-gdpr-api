<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\RequestInterface;

/**
 * Reads the request a guest's e-mailed link was sent for, so a page can name it before the guest acts on it
 *
 * @api
 */
interface GuestRequestLookupInterface
{
    /**
     * Read a guest's request with the token from its e-mail, changing nothing
     *
     * The token is checked as confirming and cancelling check it: a token that is not the request's own, one that
     * expired while the request waited for confirmation, and a request the guest can no longer cancel all give the
     * one refusal of every link that is not valid.
     *
     * @param string $requestId Public id of the request
     * @param string $token The access token from the e-mail
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException With one message for every refusal
     */
    public function byToken(string $requestId, string $token): RequestInterface;
}
