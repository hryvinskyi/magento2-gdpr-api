<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Test\Unit\Api\Data;

use Hryvinskyi\GdprApi\Api\Data\RequestStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RequestStatusTest extends TestCase
{
    /**
     * Every stored status, with whether a request in it has reached its end
     *
     * @return array<string, array{string, bool}>
     */
    public static function finality(): array
    {
        return [
            'waiting for the e-mail confirmation' => ['pending_confirmation', false],
            'waiting for its run' => ['scheduled', false],
            'running' => ['running', false],
            'completed' => ['completed', true],
            'failed, so it can still be retried or cancelled' => ['failed', false],
            'cancelled' => ['cancelled', true],
            'expired unconfirmed' => ['expired', true],
        ];
    }

    #[DataProvider('finality')]
    public function testOnlyACompletedCancelledOrExpiredRequestHasReachedItsEnd(
        string $status,
        bool $final
    ): void {
        self::assertSame($final, RequestStatus::from($status)->isTerminal());
    }

    /**
     * Every stored status, with whether a request in it still holds its subject's one place for a request of its kind
     *
     * @return array<string, array{string, bool}>
     */
    public static function openness(): array
    {
        return [
            'waiting for the e-mail confirmation' => ['pending_confirmation', true],
            'waiting for its run' => ['scheduled', true],
            'running' => ['running', true],
            'completed' => ['completed', false],
            'failed, until it is retried or cancelled' => ['failed', true],
            'cancelled' => ['cancelled', false],
            'expired unconfirmed' => ['expired', false],
        ];
    }

    #[DataProvider('openness')]
    public function testARequestBlocksAnotherOfItsKindWhileWaitingRunningOrFailed(
        string $status,
        bool $open
    ): void {
        self::assertSame($open, RequestStatus::from($status)->isOpen());
    }

    /**
     * Every stored status, with whether the subject and a store operator may cancel a request in it
     *
     * @return array<string, array{string, bool, bool}>
     */
    public static function cancellation(): array
    {
        return [
            'waiting for the e-mail confirmation' => ['pending_confirmation', true, true],
            'waiting for its run' => ['scheduled', true, true],
            'running' => ['running', false, false],
            'completed' => ['completed', false, false],
            'failed, which only an operator cancels' => ['failed', false, true],
            'cancelled' => ['cancelled', false, false],
            'expired unconfirmed' => ['expired', false, false],
        ];
    }

    /**
     * The subject cancels its own request only while it still waits: for confirmation, or for its run. A store
     * operator cancels in those statuses too, and also a request that failed. Nobody cancels a running or a final
     * request.
     *
     * @param string $status
     * @param bool $bySubject
     * @param bool $byOperator
     * @return void
     */
    #[DataProvider('cancellation')]
    public function testTheSubjectCancelsAWaitingRequestAndAnOperatorAlsoAFailedOne(
        string $status,
        bool $bySubject,
        bool $byOperator
    ): void {
        $request = RequestStatus::from($status);

        self::assertSame(
            ['subject' => $bySubject, 'operator' => $byOperator],
            ['subject' => $request->isCancellableBySubject(), 'operator' => $request->isCancellableByOperator()]
        );
    }

    /**
     * Every stored status, with whether the subject may still confirm a request in it
     *
     * @return array<string, array{string, bool}>
     */
    public static function confirmation(): array
    {
        return [
            'waiting for the e-mail confirmation' => ['pending_confirmation', true],
            'already confirmed, waiting for its run' => ['scheduled', false],
            'running' => ['running', false],
            'completed' => ['completed', false],
            'failed' => ['failed', false],
            'cancelled' => ['cancelled', false],
            'expired unconfirmed' => ['expired', false],
        ];
    }

    /**
     * Only a request that still waits for its e-mail confirmation can be confirmed; a link that also cancels stays
     * live after the confirmation, but offers no second confirmation
     *
     * @param string $status
     * @param bool $confirmable
     * @return void
     */
    #[DataProvider('confirmation')]
    public function testOnlyARequestWaitingForItsConfirmationCanBeConfirmedByTheSubject(
        string $status,
        bool $confirmable
    ): void {
        self::assertSame($confirmable, RequestStatus::from($status)->isConfirmableBySubject());
    }
}
