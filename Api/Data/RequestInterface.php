<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * A data-subject request as every API shows it
 *
 * A read-only snapshot: changing a request goes through the request services, never through this object. It holds
 * no e-mail address, token or archive file name. Types, statuses, origins and kinds are the stored values of
 * RequestType, RequestStatus, RequestOrigin and SubjectKind.
 *
 * @api
 */
interface RequestInterface
{
    /**
     * Get the public id of the request
     *
     * @return string 32 lower-case hexadecimal characters
     */
    public function getRequestId(): string;

    /**
     * Get the type of the request: export, erase or anonymise
     *
     * @return string
     */
    public function getType(): string;

    /**
     * Get the status of the request
     *
     * @return string One of pending_confirmation, scheduled, running, completed, failed, cancelled, expired
     */
    public function getStatus(): string;

    /**
     * Get who made the request: customer, guest, admin, cli or automatic
     *
     * @return string
     */
    public function getOrigin(): string;

    /**
     * Get the kind of subject the request is about: customer or guest
     *
     * @return string
     */
    public function getSubjectKind(): string;

    /**
     * Get the id of the subject's customer account
     *
     * The id is kept after the account is deleted.
     *
     * @return int|null Account id for a customer subject, null for a guest subject
     */
    public function getCustomerId(): ?int;

    /**
     * Get the website of the subject
     *
     * @return int
     */
    public function getWebsiteId(): int;

    /**
     * Get the moment the request was made
     *
     * @return string ISO 8601 date and time in UTC
     */
    public function getRequestedAt(): string;

    /**
     * Get the date by which the store must respond: the request's date plus one calendar month
     *
     * @return string Date as Y-m-d, in the store's default time zone
     */
    public function getRespondBy(): string;

    /**
     * Check whether the respond-by date has passed while the request is not final
     *
     * @return bool
     */
    public function isOverdue(): bool;

    /**
     * Get the moment from which the request may run
     *
     * @return string|null ISO 8601 date and time in UTC, or null while the request waits for its confirmation
     */
    public function getExecuteAfter(): ?string;

    /**
     * Get the moment the request reached a final status: completed, cancelled or expired
     *
     * @return string|null ISO 8601 date and time in UTC, or null while it is not final; a failed request is not final
     *     and has none
     */
    public function getFinishedAt(): ?string;

    /**
     * Check whether the subject may still cancel the request
     *
     * @return bool
     */
    public function isCancellable(): bool;

    /**
     * Get why the last run failed
     *
     * @return string|null One of entity_failed, error, interrupted, subject_missing; null unless the request failed
     */
    public function getFailureReason(): ?string;

    /**
     * Get the code of the entity a failed run stopped on
     *
     * @return string|null
     */
    public function getFailedEntity(): ?string;

    /**
     * Check whether the export archive of the request can be downloaded now
     *
     * @return bool
     */
    public function isArchiveAvailable(): bool;

    /**
     * Get the moment the export archive is deleted
     *
     * @return string|null ISO 8601 date and time in UTC, or null when the request has no archive
     */
    public function getArchiveExpiresAt(): ?string;
}
