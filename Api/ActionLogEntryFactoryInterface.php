<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\ActionLogEntryInterface;
use Hryvinskyi\GdprApi\Api\Data\ActorType;

/**
 * Creates entries of the privacy action log, stamped with the current moment
 *
 * Every code is checked against the code grammar ^[a-z][a-z0-9_]{0,47}\z, and an entity code against the entity
 * grammar ^[a-z][a-z0-9_]{0,63}\z, so no free text, and so no personal data, can reach the log through a code. The
 * actor is one of the closed set of actor types, stored as its value.
 *
 * @api
 */
interface ActionLogEntryFactoryInterface
{
    /**
     * Create an entry
     *
     * @param string $action Action code, such as request_created
     * @param ActorType $actorType Who acted
     * @param int|null $actorId Customer, admin user or integration id of the actor
     * @param string|null $actorName Username of an admin user; null for every other actor
     * @param string|null $requestId Public id of the request concerned
     * @param string|null $subjectKey Keyed hash of the subject concerned
     * @param string|null $subjectKind Kind of the subject concerned
     * @param int|null $customerId Customer account concerned
     * @param string|null $entityCode Entity concerned
     * @param int|null $records Number of records touched
     * @param string|null $detailCode Code that details the action
     * @return ActionLogEntryInterface
     * @throws \InvalidArgumentException When a code is outside the code grammar
     */
    public function create(
        string $action,
        ActorType $actorType,
        ?int $actorId,
        ?string $actorName,
        ?string $requestId,
        ?string $subjectKey,
        ?string $subjectKind,
        ?int $customerId,
        ?string $entityCode,
        ?int $records,
        ?string $detailCode
    ): ActionLogEntryInterface;
}
