<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * One row of the privacy action log: what happened to which request, done by whom
 *
 * The log is append-only, and an entry holds codes, ids, counts, the subject key and an admin username only: never an
 * e-mail address, a name, an address, an IP address, a phone number or a token. Free text cannot be written to it.
 *
 * @api
 */
interface ActionLogEntryInterface
{
    /**
     * Get the moment the action happened
     *
     * @return \DateTimeImmutable
     */
    public function getOccurredAt(): \DateTimeImmutable;

    /**
     * Get the code of the action, such as request_created or entity_processed
     *
     * @return string
     */
    public function getAction(): string;

    /**
     * Get who acted, as stored
     *
     * @return string The value of an ActorType case
     */
    public function getActorType(): string;

    /**
     * Get the id of the actor: a customer, admin user or integration id
     *
     * @return int|null
     */
    public function getActorId(): ?int;

    /**
     * Get the username of the admin user who acted
     *
     * @return string|null Null for every actor but an admin user
     */
    public function getActorName(): ?string;

    /**
     * Get the public id of the request the action concerns
     *
     * @return string|null
     */
    public function getRequestId(): ?string;

    /**
     * Get the kind of subject the action concerns
     *
     * @return string|null A SubjectKind value
     */
    public function getSubjectKind(): ?string;

    /**
     * Get the id of the customer account the action concerns
     *
     * @return int|null
     */
    public function getCustomerId(): ?int;

    /**
     * Get the keyed hash that finds a subject's rows without its e-mail address
     *
     * @return string|null
     */
    public function getSubjectKey(): ?string;

    /**
     * Get the code of the entity the action concerns
     *
     * @return string|null
     */
    public function getEntityCode(): ?string;

    /**
     * Get the number of records the action touched
     *
     * @return int|null
     */
    public function getRecords(): ?int;

    /**
     * Get the code that details the action, such as the reason a run failed
     *
     * @return string|null
     */
    public function getDetailCode(): ?string;
}
