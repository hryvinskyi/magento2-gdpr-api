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
 * Cancel and retry for the admin API
 *
 * The actor written to the privacy action log is the API's authenticated user (an admin user, or an integration),
 * never a value the caller sends. Otherwise each method behaves as its namesake in AdminRequestManagementInterface.
 *
 * @api
 */
interface AdminRequestActionsInterface
{
    /**
     * Cancel a request that waits for confirmation or for its run, or that failed
     *
     * @param string $requestId Public id of the request
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The cancelled request
     * @throws \Magento\Framework\Exception\NoSuchEntityException When the id is unknown
     * @throws \Magento\Framework\Exception\LocalizedException When the request is running or final
     */
    public function cancel(string $requestId): RequestInterface;

    /**
     * Schedule a failed request to run again now, resuming after the entities already processed
     *
     * @param string $requestId Public id of the request
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The scheduled request
     * @throws \Magento\Framework\Exception\NoSuchEntityException When the id is unknown
     * @throws \Magento\Framework\Exception\LocalizedException When the request has not failed
     */
    public function retry(string $requestId): RequestInterface;
}
