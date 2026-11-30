<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

/**
 * One page of data-subject requests matching a search
 *
 * @api
 */
interface RequestSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get the requests of the page
     *
     * @return \Hryvinskyi\GdprApi\Api\Data\RequestInterface[]
     */
    public function getItems();

    /**
     * Set the requests of the page
     *
     * @param \Hryvinskyi\GdprApi\Api\Data\RequestInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
