<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\SubjectInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Finds the data subject behind a customer id or an e-mail address
 *
 * @api
 */
interface SubjectResolverInterface
{
    /**
     * Get the customer subject of an existing account
     *
     * @param int $customerId Id of the account
     * @return SubjectInterface Customer subject with the account's e-mail address and website
     * @throws NoSuchEntityException When no account has the id
     */
    public function byCustomerId(int $customerId): SubjectInterface;

    /**
     * Get the subject of an e-mail address in one website
     *
     * @param string $email E-mail address
     * @param int $websiteId Website
     * @return SubjectInterface Customer subject when the website has an account with the address, else guest subject
     * @throws \InvalidArgumentException When the address or the website id is not one a subject can hold
     */
    public function byEmail(string $email, int $websiteId): SubjectInterface;
}
