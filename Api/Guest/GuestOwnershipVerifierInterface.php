<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Guest;

use Hryvinskyi\GdprApi\Api\Data\GuestClaimInterface;
use Hryvinskyi\GdprApi\Api\Data\SubjectInterface;

/**
 * Checks a guest's claim to an order against the store's own records
 *
 * The guest learns nothing from the check: the caller answers a match and a mismatch alike, so the verifier never
 * throws for a claim that does not match.
 *
 * @api
 */
interface GuestOwnershipVerifierInterface
{
    /**
     * Find the guest subject a claim proves
     *
     * @param GuestClaimInterface $claim Order number, e-mail address, and billing lastname or postcode
     * @param int $websiteId Website the claim is made in
     * @return SubjectInterface|null Guest subject of the order's own e-mail address when the claim matches, else null
     */
    public function verify(GuestClaimInterface $claim, int $websiteId): ?SubjectInterface;
}
