<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Test\Unit\Api\Data;

use Hryvinskyi\GdprApi\Api\Data\ActorType;
use PHPUnit\Framework\TestCase;

/**
 * The privacy action log stores an actor type for good and the admin listing filters on it, so the set of actor types
 * and the value each one is stored as never change
 */
class ActorTypeTest extends TestCase
{
    /**
     * @return void
     */
    public function testTheActorTypesAndTheirStoredValuesAreFixed(): void
    {
        self::assertSame(
            [
                'Admin' => 'admin',
                'Customer' => 'customer',
                'Guest' => 'guest',
                'Cli' => 'cli',
                'Cron' => 'cron',
                'Integration' => 'integration',
                'Runner' => 'runner',
                'Subject' => 'subject',
            ],
            array_combine(
                array_map(static fn (ActorType $actor): string => $actor->name, ActorType::cases()),
                array_map(static fn (ActorType $actor): string => $actor->value, ActorType::cases())
            )
        );
    }
}
