<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Exception;

use Magento\Framework\Exception\LocalizedException;

/**
 * A request is refused because what the caller sent is incomplete or malformed: an unknown type or origin, a missing
 * password, a subject named in a way the service does not accept, a claim without the fields it needs
 *
 * Its message is written for the person who asked, and may be shown to them.
 *
 * @api
 */
class InvalidRequestException extends LocalizedException
{
}
