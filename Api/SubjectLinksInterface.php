<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

/**
 * The storefront addresses that e-mails and download links point a subject to
 *
 * A store without the storefront pages answers null, and the e-mail leaves that link out.
 *
 * @api
 */
interface SubjectLinksInterface
{
    /**
     * Get the address of the customer's privacy page
     *
     * @param int $storeId Store view the link is for
     * @return string|null
     */
    public function privacyPageUrl(int $storeId): ?string;

    /**
     * Get the address a guest opens to confirm a request
     *
     * @param string $requestId Public id of the request
     * @param string $token The guest's access token, in plain text
     * @param int $storeId Store view the link is for
     * @return string|null
     */
    public function guestConfirmUrl(string $requestId, string $token, int $storeId): ?string;

    /**
     * Get the address a guest opens to cancel a request
     *
     * @param string $requestId Public id of the request
     * @param string $token The guest's access token, in plain text
     * @param int $storeId Store view the link is for
     * @return string|null
     */
    public function guestCancelUrl(string $requestId, string $token, int $storeId): ?string;

    /**
     * Get the address that downloads an export archive
     *
     * @param string $requestId Public id of the request
     * @param string $token The download token, in plain text
     * @param int $storeId Store view the link is for
     * @return string|null
     */
    public function downloadUrl(string $requestId, string $token, int $storeId): ?string;
}
