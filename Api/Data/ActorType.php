<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * Who acted, as the privacy action log records it
 *
 * The set is closed and its values are the actor types stored in the log's rows for good, so a value never changes
 * and a case is only ever added. Every entry of the log is made with one of them; screens that show the log name each
 * case with their own wording.
 *
 * @api
 */
enum ActorType: string
{
    /**
     * An admin user, in the admin panel or through the admin API
     */
    case Admin = 'admin';

    /**
     * The signed-in account holder
     */
    case Customer = 'customer';

    /**
     * A shopper without an account, acting with the token of a request's e-mail
     */
    case Guest = 'guest';

    /**
     * An operator on the command line
     */
    case Cli = 'cli';

    /**
     * The store's scheduled jobs: housekeeping, age-based anonymisation and the inactive-subject clean-up, including
     * the requests that clean-up makes
     */
    case Cron = 'cron';

    /**
     * An integration calling the admin API with its own token
     */
    case Integration = 'integration';

    /**
     * The run of a request, whether cron or the command line started it
     */
    case Runner = 'runner';

    /**
     * The person a request is about, downloading its export with the e-mailed token
     */
    case Subject = 'subject';
}
