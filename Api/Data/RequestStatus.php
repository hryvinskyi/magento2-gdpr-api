<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * Where a data-subject request stands in its life
 *
 * A request moves only along these steps:
 * - pending confirmation: a guest's request waits for the link in its e-mail; it becomes scheduled, cancelled or
 *   expired;
 * - scheduled: it waits for its run; it becomes running or cancelled;
 * - running: a run has claimed it; it becomes completed or failed;
 * - failed: a run stopped on an entity; it is scheduled again by a retry, or cancelled by an operator;
 * - completed, cancelled and expired are final.
 *
 * The values are stored with the request and travel as they are through every API.
 *
 * @api
 */
enum RequestStatus: string
{
    case PendingConfirmation = 'pending_confirmation';
    case Scheduled = 'scheduled';
    case Running = 'running';
    case Completed = 'completed';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Expired = 'expired';

    /**
     * Check whether the request has reached its end and can never change again
     *
     * A final request no longer holds the subject's e-mail or access token, and it is never overdue.
     *
     * @return bool
     */
    public function isTerminal(): bool
    {
        return match ($this) {
            self::PendingConfirmation, self::Scheduled, self::Running, self::Failed => false,
            self::Completed, self::Cancelled, self::Expired => true,
        };
    }

    /**
     * Check whether the request still holds its subject's one place for a request of its kind
     *
     * While a request is open, the same subject cannot make another request of the same kind: one export, and one
     * destructive request. A failed request stays open until it is retried to completion or cancelled.
     *
     * @return bool
     */
    public function isOpen(): bool
    {
        return match ($this) {
            self::PendingConfirmation, self::Scheduled, self::Running, self::Failed => true,
            self::Completed, self::Cancelled, self::Expired => false,
        };
    }

    /**
     * Check whether the subject may cancel its own request in this status
     *
     * The subject cancels only while the request still waits: for its confirmation, or for its run (also after its
     * run time has come, until a run claims it).
     *
     * @return bool
     */
    public function isCancellableBySubject(): bool
    {
        return match ($this) {
            self::PendingConfirmation, self::Scheduled => true,
            self::Running, self::Completed, self::Failed, self::Cancelled, self::Expired => false,
        };
    }

    /**
     * Check whether the subject may confirm its own request in this status
     *
     * Only a request that still waits for the confirmation link in its e-mail can be confirmed. The same link keeps
     * cancelling the request after it was confirmed, so a live link alone does not mean a confirmation is offered.
     *
     * @return bool
     */
    public function isConfirmableBySubject(): bool
    {
        return match ($this) {
            self::PendingConfirmation => true,
            self::Scheduled, self::Running, self::Completed, self::Failed, self::Cancelled, self::Expired => false,
        };
    }

    /**
     * Check whether a store operator may cancel a request in this status
     *
     * An operator (an admin user, the admin API or the command line) cancels what the subject may cancel and also a
     * request whose run failed; what that run already processed stays processed. Nobody cancels a running or a final
     * request.
     *
     * @return bool
     */
    public function isCancellableByOperator(): bool
    {
        return match ($this) {
            self::PendingConfirmation, self::Scheduled, self::Failed => true,
            self::Running, self::Completed, self::Cancelled, self::Expired => false,
        };
    }
}
