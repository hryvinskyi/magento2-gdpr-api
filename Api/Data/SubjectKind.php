<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * Which kind of person a data subject is, and so which records it covers
 *
 * - Customer: a customer account; it covers the records tied to the account's id, and never records tied only to
 *   the account's e-mail address.
 * - Guest: an e-mail address in one website; it covers the records of that address in the website's stores that no
 *   account holds.
 *
 * The values are stored with the request and travel as they are through every API.
 *
 * @api
 */
enum SubjectKind: string
{
    case Customer = 'customer';
    case Guest = 'guest';
}
