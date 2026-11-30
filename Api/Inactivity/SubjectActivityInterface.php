<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Inactivity;

use Hryvinskyi\GdprApi\Api\Data\SubjectInterface;

/**
 * Tells when a subject was last active, as one module's records show it
 *
 * @api
 */
interface SubjectActivityInterface
{
    /**
     * Get the subject's last activity this source knows of
     *
     * @param SubjectInterface $subject
     * @return \DateTimeImmutable|null Null when this source holds no activity of the subject
     */
    public function lastActivity(SubjectInterface $subject): ?\DateTimeImmutable;
}
