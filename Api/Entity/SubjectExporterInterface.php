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
 * Reads one entity's records of a subject, for an export and for a request's plan
 *
 * A customer subject covers the records tied to its customer id; a guest subject covers the records of its e-mail
 * address in its website that have no customer id. The exporter changes nothing.
 *
 * @api
 */
interface SubjectExporterInterface
{
    /**
     * Count the subject's records of the entity
     *
     * @param SubjectInterface $subject
     * @return int 0 or more
     */
    public function count(SubjectInterface $subject): int;

    /**
     * Read the subject's records of the entity, as flat sections
     *
     * @param SubjectInterface $subject
     * @return list<ExportSectionInterface> Sections in a stable order; none when the subject has no records
     */
    public function export(SubjectInterface $subject): array;
}
