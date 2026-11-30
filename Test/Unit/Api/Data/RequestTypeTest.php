<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Test\Unit\Api\Data;

use Hryvinskyi\GdprApi\Api\Data\RequestType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RequestTypeTest extends TestCase
{
    /**
     * Every stored request type, with whether it removes or replaces the subject's data
     *
     * @return array<string, array{string, bool}>
     */
    public static function destructiveness(): array
    {
        return [
            'export' => ['export', false],
            'erase' => ['erase', true],
            'anonymise' => ['anonymise', true],
        ];
    }

    #[DataProvider('destructiveness')]
    public function testEraseAndAnonymiseChangeTheSubjectsDataWhileExportOnlyReadsIt(
        string $type,
        bool $destructive
    ): void {
        self::assertSame($destructive, RequestType::from($type)->isDestructive());
    }
}
