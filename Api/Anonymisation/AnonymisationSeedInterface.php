<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Anonymisation;

/**
 * What one replaced field is: the request, the entity, the record and the field
 *
 * Its token is derived from those four values with the store's secret key, so it is the same on every run for the
 * same field and cannot be traced back to the value it replaces.
 *
 * @api
 */
interface AnonymisationSeedInterface
{
    /**
     * Get the id of the request, or of the age-based run
     *
     * @return string
     */
    public function getRequestId(): string;

    /**
     * Get the code of the entity
     *
     * @return string
     */
    public function getEntityCode(): string;

    /**
     * Get the stable key of the record within the entity
     *
     * @return string
     */
    public function getRecordKey(): string;

    /**
     * Get the code of the field
     *
     * @return string
     */
    public function getFieldCode(): string;

    /**
     * Get the keyed hash of the four values, cut to a length
     *
     * @param int $hexLength Number of characters, 1 to 64
     * @return string Lower-case hexadecimal characters
     * @throws \InvalidArgumentException When the length is outside 1 to 64
     */
    public function token(int $hexLength): string;
}
