<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Export;

use Hryvinskyi\GdprApi\Api\Data\SubjectKind;
use Hryvinskyi\GdprApi\Api\Entity\ExportSectionInterface;

/**
 * Everything one export holds, before it is rendered into the files of the archive
 *
 * @api
 */
interface ExportDocumentInterface
{
    /**
     * Get the moment the data was read
     *
     * @return \DateTimeImmutable
     */
    public function getGeneratedAt(): \DateTimeImmutable;

    /**
     * Get the kind of subject the data belongs to
     *
     * @return SubjectKind
     */
    public function getSubjectKind(): SubjectKind;

    /**
     * Get the sections of every entity, in the order the entities run
     *
     * @return list<ExportSectionInterface>
     */
    public function getSections(): array;
}
