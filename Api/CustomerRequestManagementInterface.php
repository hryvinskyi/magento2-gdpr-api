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
 * The requests a signed-in customer makes about their own account
 *
 * Every method acts only on the requests of the customer it is given: the caller passes the id of the authenticated
 * customer, never one the customer chose. When the store the account belongs to has the privacy features off, every
 * method refuses with one fixed message.
 *
 * @api
 */
interface CustomerRequestManagementInterface
{
    /**
     * Make a request about the customer's own data
     *
     * A destructive request needs the account's password, checked as a sign-in is, so a wrong one counts towards the
     * account's lockout, and a locked account is refused even with the right one.
     *
     * @param int $customerId Id of the authenticated customer
     * @param string $type export, erase or anonymise
     * @param string|null $password The account's password; required for erase and anonymise
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The new request
     * @throws \Magento\Framework\Exception\InvalidEmailOrPasswordException When the password is wrong
     * @throws \Hryvinskyi\GdprApi\Api\Exception\OpenRequestExistsException When the customer already has an open
     *     request of the same kind
     * @throws \Hryvinskyi\GdprApi\Api\Exception\InvalidRequestException When the type is unknown, or the password of a
     *     destructive request is missing
     * @throws \Hryvinskyi\GdprApi\Api\Exception\AccountLockedException When a destructive request is made for an
     *     account that is locked, whatever the password
     * @throws \Magento\Framework\Exception\NoSuchEntityException When the account does not exist
     * @throws \Magento\Framework\Exception\LocalizedException When the store has the privacy features off
     */
    public function create(
        int $customerId,
        string $type,
        ?string $password = null
    ): RequestInterface;

    /**
     * Get the customer's requests
     *
     * @param int $customerId Id of the authenticated customer
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface[] Newest first
     * @throws \Magento\Framework\Exception\LocalizedException When the store has the privacy features off
     */
    public function getList(int $customerId): array;

    /**
     * Cancel one of the customer's requests while it waits for its run
     *
     * @param int $customerId Id of the authenticated customer
     * @param string $requestId Public id of the request
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The cancelled request
     * @throws \Magento\Framework\Exception\NoSuchEntityException When the id is unknown or belongs to another subject
     * @throws \Magento\Framework\Exception\LocalizedException When the request is running or final, or the store has
     *     the privacy features off
     */
    public function cancel(int $customerId, string $requestId): RequestInterface;

    /**
     * Issue a new link that downloads the export archive of one of the customer's requests
     *
     * @param int $customerId Id of the authenticated customer
     * @param string $requestId Public id of the export request
     * @return string Download address, valid until the archive expires
     * @throws \Magento\Framework\Exception\LocalizedException When the request is not the customer's, it has no
     *     archive to download, the store has no download page, or the store has the privacy features off
     */
    public function issueDownloadLink(int $customerId, string $requestId): string;
}
