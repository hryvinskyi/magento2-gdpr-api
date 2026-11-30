<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Anonymisation;

/**
 * The anonymisation strategy of one field type, such as e-mail, name or phone
 *
 * The replacement depends only on the value and the seed, so the same seed always gives the same replacement, and
 * the strategy keeps no state between calls.
 *
 * @api
 */
interface FieldAnonymiserInterface
{
    /**
     * Get the value that replaces a field's value
     *
     * @param string|int|float|null $value The field's current value
     * @param AnonymisationSeedInterface $seed Identifies the request, entity, record and field being replaced
     * @return string|int|float|null Replacement value; null for a null value
     */
    public function anonymise(string|int|float|null $value, AnonymisationSeedInterface $seed): string|int|float|null;
}
