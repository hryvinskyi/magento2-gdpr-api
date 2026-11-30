<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\RequestInterface;
use Hryvinskyi\GdprApi\Api\Data\RequestSearchResultsInterface;
use Hryvinskyi\GdprApi\Api\Data\SubjectReferenceInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

/**
 * The requests store operators make and manage, from the admin panel, the command line or the store's own clean-up
 *
 * A request made here waits no delay and sends no e-mail to the subject. The acting admin user is a parameter, so
 * this interface is for callers that know the actor themselves; the admin API reaches cancel and retry through
 * AdminRequestActionsInterface, which reads the actor from the API's authenticated user.
 *
 * @api
 */
interface AdminRequestManagementInterface
{
    /**
     * Make a request about a subject
     *
     * @param \Hryvinskyi\GdprApi\Api\Data\SubjectReferenceInterface $subject A customer id alone, or an e-mail
     *     address with its website
     * @param string $type export, erase or anonymise
     * @param string $origin admin, cli or automatic
     * @param int|null $adminUserId Id of the acting admin user, for the privacy action log
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The new request
     * @throws \Hryvinskyi\GdprApi\Api\Exception\OpenRequestExistsException When the subject already has an open
     *     request of the same kind
     * @throws \Hryvinskyi\GdprApi\Api\Exception\InvalidRequestException When the type or the origin is unknown, or the
     *     subject is named any other way
     * @throws \Magento\Framework\Exception\NoSuchEntityException When the customer id names no account
     */
    public function create(
        SubjectReferenceInterface $subject,
        string $type,
        string $origin = 'admin',
        ?int $adminUserId = null
    ): RequestInterface;

    /**
     * Get one request
     *
     * @param string $requestId Public id of the request
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException When the id is unknown
     */
    public function get(string $requestId): RequestInterface;

    /**
     * Search the requests
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria Filters, sort orders and page
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestSearchResultsInterface
     * @throws \Magento\Framework\Exception\InputException When the criteria name a field that cannot be searched
     */
    public function getList(
        SearchCriteriaInterface $searchCriteria
    ): RequestSearchResultsInterface;

    /**
     * Cancel a request that waits for confirmation or for its run, or that failed
     *
     * The entities a failed run already processed stay processed.
     *
     * @param string $requestId Public id of the request
     * @param int|null $adminUserId Id of the acting admin user, for the privacy action log
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The cancelled request
     * @throws \Magento\Framework\Exception\NoSuchEntityException When the id is unknown
     * @throws \Magento\Framework\Exception\LocalizedException When the request is running or final
     */
    public function cancel(string $requestId, ?int $adminUserId = null): RequestInterface;

    /**
     * Schedule a failed request to run again now, resuming after the entities already processed
     *
     * @param string $requestId Public id of the request
     * @param int|null $adminUserId Id of the acting admin user, for the privacy action log
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The scheduled request
     * @throws \Magento\Framework\Exception\NoSuchEntityException When the id is unknown
     * @throws \Magento\Framework\Exception\LocalizedException When the request has not failed
     */
    public function retry(string $requestId, ?int $adminUserId = null): RequestInterface;
}
