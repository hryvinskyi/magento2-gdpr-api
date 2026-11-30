<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Test\Unit\Api\Data;

use Hryvinskyi\GdprApi\Api\Data\ActorType;
use Hryvinskyi\GdprApi\Api\Data\RequestOrigin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RequestOriginTest extends TestCase
{
    /**
     * Every stored origin, with the actor journaled as making a request of that origin
     *
     * @return array<string, array{string, ActorType}>
     */
    public static function makers(): array
    {
        return [
            'the signed-in account holder' => ['customer', ActorType::Customer],
            'a guest with the e-mailed link' => ['guest', ActorType::Guest],
            'an admin user' => ['admin', ActorType::Admin],
            'an operator on the command line' => ['cli', ActorType::Cli],
            'the store clean-up, which the scheduled jobs run' => ['automatic', ActorType::Cron],
        ];
    }

    /**
     * A request is journaled as made by whoever its origin names; the store's own clean-up runs in the scheduled
     * jobs, so its requests are made by cron, the actor that also journals queuing them
     *
     * @param string $origin
     * @param ActorType $actor
     * @return void
     */
    #[DataProvider('makers')]
    public function testARequestIsJournaledAsMadeByTheActorItsOriginNames(string $origin, ActorType $actor): void
    {
        self::assertSame($actor, RequestOrigin::from($origin)->actorType());
    }
}
