<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Entity;

/**
 * Anonymises an entity's records once they are older than the store keeps them, whoever their subject is
 *
 * It is called in batches until it reports that nothing was left. A record it has anonymised is never counted again.
 * Each batch runs inside a database transaction the caller holds, which it never opens, commits or rolls back itself:
 * a batch that throws is rolled back whole, so it leaves no record half anonymised.
 *
 * @api
 */
interface AgedRecordAnonymiserInterface
{
    /**
     * Anonymise one batch of records created before the cutoff that are not anonymised yet
     *
     * @param \DateTimeImmutable $cutoff Records created before this moment are anonymised
     * @param AnonymisationInstructionInterface $instruction Fields to replace, their replacement values, and the
     *     website whose records are concerned
     * @param int $limit Largest number of records to change in this batch
     * @return int Number of records changed; 0 means none are left
     */
    public function anonymiseOlderThan(
        \DateTimeImmutable $cutoff,
        AnonymisationInstructionInterface $instruction,
        int $limit
    ): int;
}
