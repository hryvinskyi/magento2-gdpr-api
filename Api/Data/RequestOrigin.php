<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * Who made a data-subject request
 *
 * - Customer: the account holder, signed in.
 * - Guest: a shopper without an account, who proves control of the e-mail address through a confirmation link.
 * - Admin: a store operator, in the admin panel or through the admin API.
 * - Cli: an operator on the command line.
 * - Automatic: the store's own clean-up of inactive subjects.
 *
 * Only a request the subject made itself sends e-mails to the subject. The values are stored with the request and
 * travel as they are through every API. A request is journaled as made by the actor its origin names; the store's own
 * clean-up runs in the scheduled jobs, so its requests are made by cron.
 *
 * @api
 */
enum RequestOrigin: string
{
    case Customer = 'customer';
    case Guest = 'guest';
    case Admin = 'admin';
    case Cli = 'cli';
    case Automatic = 'automatic';

    /**
     * Get the actor journaled as making a request of this origin
     *
     * @return ActorType
     */
    public function actorType(): ActorType
    {
        return match ($this) {
            self::Customer => ActorType::Customer,
            self::Guest => ActorType::Guest,
            self::Admin => ActorType::Admin,
            self::Cli => ActorType::Cli,
            self::Automatic => ActorType::Cron,
        };
    }
}
