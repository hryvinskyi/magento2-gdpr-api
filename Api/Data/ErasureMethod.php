<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * How an erase request treats the records of one entity
 *
 * - Delete: the records are removed.
 * - Anonymise: the records stay, and their personal fields are replaced with values that identify nobody.
 *
 * The values are stored in the store's configuration and travel as they are through every API.
 *
 * @api
 */
enum ErasureMethod: string
{
    case Delete = 'delete';
    case Anonymise = 'anonymise';
}
