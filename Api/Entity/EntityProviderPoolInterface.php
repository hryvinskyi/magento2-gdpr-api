<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Entity;

use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Every kind of personal data the installed modules contribute
 *
 * A contribution the pool cannot accept (a duplicate code, a code outside the grammar, a default method its provider
 * cannot run) fails the first call loudly, naming the code, rather than leaving the entity out.
 *
 * @api
 */
interface EntityProviderPoolInterface
{
    /**
     * Get every provider, in the order a run processes them
     *
     * @return list<EntityProviderInterface> Ascending sort order, then code
     */
    public function all(): array;

    /**
     * Get the provider of one entity
     *
     * @param string $code Entity code
     * @return EntityProviderInterface
     * @throws NoSuchEntityException When no installed module contributes the entity
     */
    public function get(string $code): EntityProviderInterface;
}
