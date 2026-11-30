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
 * Anonymises one entity's records of a subject, replacing only the fields the instruction includes
 *
 * The run calls it inside a transaction it owns, so the anonymiser never begins or commits one on a connection
 * itself. Every replacement value comes from the instruction, which gives the same value for the same request,
 * entity, record and field: running it again for the same request writes the same values. A failure is thrown,
 * never swallowed.
 *
 * @api
 */
interface SubjectAnonymiserInterface
{
    /**
     * Anonymise the subject's records of the entity
     *
     * @param SubjectInterface $subject
     * @param AnonymisationInstructionInterface $instruction Fields to replace, and their replacement values
     * @return int Number of records changed
     */
    public function anonymise(SubjectInterface $subject, AnonymisationInstructionInterface $instruction): int;
}
