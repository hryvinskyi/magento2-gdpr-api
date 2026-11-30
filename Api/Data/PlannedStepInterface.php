<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * One entity of a request's plan: what a run would do to it, and how many of the subject's records it would touch
 *
 * A read-only value, shown before a request is made (a dry run, the admin's confirmation page).
 *
 * @api
 */
interface PlannedStepInterface
{
    /**
     * Get the code of the entity
     *
     * @return string
     */
    public function getEntityCode(): string;

    /**
     * Get the name of the entity, translated for the current locale
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get what the run would do to the entity's records
     *
     * @return string|null An ErasureMethod value, or null for an export
     */
    public function getMethod(): ?string;

    /**
     * Get the number of the subject's records the entity holds now
     *
     * @return int
     */
    public function getRecordCount(): int;
}
