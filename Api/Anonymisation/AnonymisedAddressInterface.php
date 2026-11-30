<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Anonymisation;

/**
 * Tells an anonymised e-mail address from a live one
 *
 * An address in the reserved ".invalid" top-level domain, in any case, is anonymised: no such address can ever reach
 * anyone, and every address the e-mail field type writes is one. A subject with such an address is never proposed
 * for clean-up and never treated as a live shopper.
 *
 * @api
 */
interface AnonymisedAddressInterface
{
    /**
     * Check whether an address is an anonymised one
     *
     * @param string $email
     * @return bool
     */
    public function isAnonymised(string $email): bool;

    /**
     * Get the pattern of a SQL LIKE condition that matches the anonymised addresses
     *
     * Bound as a parameter (column LIKE ? to keep the anonymised rows, NOT LIKE ? to leave them out); the database's
     * case-insensitive collation of e-mail columns matches it in any case.
     *
     * @return string
     */
    public function sqlLikePattern(): string;
}
