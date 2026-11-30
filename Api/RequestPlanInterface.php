<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api;

use Hryvinskyi\GdprApi\Api\Data\PlannedStepInterface;
use Hryvinskyi\GdprApi\Api\Data\SubjectInterface;
use Hryvinskyi\GdprApi\Api\Exception\InvalidRequestException;

/**
 * Tells what a request would do to a subject's data, without making it
 *
 * @api
 */
interface RequestPlanInterface
{
    /**
     * Get one step per entity a request of the type would process, in the order a run would process them
     *
     * The method of each step is the one the store's erasure rules choose for the subject's website.
     *
     * @param SubjectInterface $subject
     * @param string $type export, erase or anonymise
     * @return list<PlannedStepInterface>
     * @throws InvalidRequestException When the type is unknown
     */
    public function plan(SubjectInterface $subject, string $type): array;
}
