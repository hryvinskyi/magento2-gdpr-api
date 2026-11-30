<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\ArchiveFileInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Opens the export archive of a request for download
 *
 * Every download that opens is written to the privacy action log.
 *
 * @api
 */
interface ArchiveAccessInterface
{
    /**
     * Open an archive with a download token
     *
     * @param string $requestId Public id of the request
     * @param string $token The download token, in plain text
     * @return ArchiveFileInterface
     * @throws NoSuchEntityException With one message for an unknown id, a wrong or expired token, and an archive that
     *     is gone
     */
    public function open(string $requestId, string $token): ArchiveFileInterface;

    /**
     * Open the archive of a signed-in customer's own export, which needs no token
     *
     * The download is written to the privacy action log as the customer's. No token is issued, so nothing is left
     * that opens the archive again without the customer's session.
     *
     * @param string $requestId Public id of the request
     * @param int $customerId Id of the authenticated customer
     * @return ArchiveFileInterface
     * @throws NoSuchEntityException With the one message of every refusal, for an unknown id, another subject's
     *     request, and a request with no archive to download
     */
    public function openForCustomer(string $requestId, int $customerId): ArchiveFileInterface;

    /**
     * Open an archive for an admin user, who needs no token
     *
     * @param string $requestId Public id of the request
     * @param int $adminUserId Id of the admin user downloading it, for the privacy action log
     * @return ArchiveFileInterface
     * @throws NoSuchEntityException When the id is unknown or the request has no archive to download
     */
    public function openForAdmin(string $requestId, int $adminUserId): ArchiveFileInterface;
}
