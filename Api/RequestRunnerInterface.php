<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\RequestInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Runs scheduled requests
 *
 * A run claims a request before it starts, so two processes never run the same request. A run that fails marks the
 * request failed and does not throw: the failure is the request's status.
 *
 * @api
 */
interface RequestRunnerInterface
{
    /**
     * Run the scheduled requests whose moment has come
     *
     * @param int $limit Largest number of requests to run
     * @return int Number of requests this call claimed and ran
     */
    public function runDue(int $limit): int;

    /**
     * Run one scheduled request now, claiming it as a scheduled run does
     *
     * @param string $requestId Public id of the request
     * @return RequestInterface The request after its run, completed or failed
     * @throws NoSuchEntityException When the id is unknown
     * @throws LocalizedException When the request is not scheduled, another request of its subject is running, or
     *     another process claimed it first
     */
    public function runNow(string $requestId): RequestInterface;
}
