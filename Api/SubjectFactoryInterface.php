<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\SubjectInterface;

/**
 * Creates data subjects, refusing every value a subject cannot hold
 *
 * The e-mail address is trimmed and lower-cased. Nothing is looked up: whether the account or the address exists is
 * the subject resolver's question.
 *
 * @api
 */
interface SubjectFactoryInterface
{
    /**
     * Create the subject of a customer account
     *
     * @param int $customerId Id of the account
     * @param string $email The account's e-mail address
     * @param int $websiteId The account's website
     * @return SubjectInterface
     * @throws \InvalidArgumentException When the id is below 1, the address has no "@" or is longer than 255
     *     characters, or the website id is negative
     */
    public function forCustomer(int $customerId, string $email, int $websiteId): SubjectInterface;

    /**
     * Create the subject of a guest e-mail address in one website
     *
     * @param string $email E-mail address
     * @param int $websiteId Website the address shopped in
     * @return SubjectInterface
     * @throws \InvalidArgumentException When the address has no "@" or is longer than 255 characters, or the website
     *     id is negative
     */
    public function forGuest(string $email, int $websiteId): SubjectInterface;
}
