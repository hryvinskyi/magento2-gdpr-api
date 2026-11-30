<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Entity;

use Hryvinskyi\GdprApi\Api\Data\SubjectInterface;

/**
 * Deletes one entity's records of a subject
 *
 * The run calls it inside a transaction it owns, so the deleter never begins or commits one on a connection itself.
 * Running it again for the same request leaves the same state: what is already gone deletes nothing. A failure is
 * thrown, never swallowed, so the run stops and the transaction rolls back.
 *
 * @api
 */
interface SubjectDeleterInterface
{
    /**
     * Delete the subject's records of the entity
     *
     * @param SubjectInterface $subject
     * @param ErasureContextInterface $context The request the deletion runs for
     * @return int Number of the entity's own rows removed, 0 when none were left
     */
    public function delete(SubjectInterface $subject, ErasureContextInterface $context): int;
}
