<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\RequestInterface;
use Hryvinskyi\GdprApi\Api\Data\SubjectReferenceInterface;

/**
 * Anonymise requests made through the admin API
 *
 * One interface per request type, so that each type sits behind its own permission. The request's origin is admin,
 * and the actor written to the privacy action log is the API's authenticated user, never a value the caller sends.
 *
 * @api
 */
interface AdminAnonymiseRequestInterface
{
    /**
     * Make an anonymise request about a subject
     *
     * @param \Hryvinskyi\GdprApi\Api\Data\SubjectReferenceInterface $subject A customer id alone, or an e-mail
     *     address with its website
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface The new request
     * @throws \Hryvinskyi\GdprApi\Api\Exception\OpenRequestExistsException When the subject already has an open
     *     erase or anonymise request
     * @throws \Hryvinskyi\GdprApi\Api\Exception\InvalidRequestException When the subject is named any other way
     * @throws \Magento\Framework\Exception\NoSuchEntityException When the customer id names no account
     */
    public function create(SubjectReferenceInterface $subject): RequestInterface;
}
