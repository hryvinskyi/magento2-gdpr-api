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
 * A guest submission is refused because the client or the order number made too many attempts in the window
 *
 * Its message is written for the person who asked, says when to try again, and may be shown to them.
 *
 * @api
 */
class TooManyAttemptsException extends LocalizedException
{
}
