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
 * A new request is refused because its subject already has an open request of the same kind
 *
 * Its message is written for the person who asked, and may be shown to them.
 *
 * @api
 */
class OpenRequestExistsException extends LocalizedException
{
}
