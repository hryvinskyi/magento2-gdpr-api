<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Inactivity;

use Hryvinskyi\GdprApi\Api\Data\SubjectInterface;

/**
 * Proposes subjects that may have been inactive for long enough to be cleaned up
 *
 * A candidate is only proposed: the engine checks every activity source before it queues a request. The engine reads a
 * source page by page, so a source names its candidates in one stable order, the longest inactive first, and a page
 * starts after the offset asked for.
 *
 * @api
 */
interface InactiveSubjectSourceInterface
{
    /**
     * Get subjects whose records this source knows to be older than a moment
     *
     * @param \DateTimeImmutable $inactiveSince Subjects with no activity since this moment are candidates
     * @param int $limit Largest number of subjects to return
     * @param int $offset Number of candidates, in the source's order, to pass before the first one returned
     * @return list<SubjectInterface> Fewer than the limit only when the source has no more
     */
    public function candidates(\DateTimeImmutable $inactiveSince, int $limit, int $offset): array;
}
