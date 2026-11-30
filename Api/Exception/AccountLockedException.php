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
 * A customer's request is refused because the account is locked after too many wrong passwords
 *
 * It is a refusal of its own, apart from a wrong password, so a storefront can sign the customer out and a web API
 * can answer it as an authentication failure. Its message is fixed, says nothing about the account beyond the lock,
 * and may be shown to the customer.
 *
 * @api
 */
class AccountLockedException extends LocalizedException
{
}
