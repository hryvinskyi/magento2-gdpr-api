<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * What a guest gives to prove that an order is theirs: the order number, the order's e-mail address, and the
 * billing lastname or postcode
 *
 * This is the input shape of the guest API, filled field by field from a request body or a form, so it holds what
 * the caller sent and nothing is checked here. The guest service validates it before any ownership check.
 *
 * @api
 */
interface GuestClaimInterface
{
    /**
     * Get the order number
     *
     * @return string
     */
    public function getOrderNumber(): string;

    /**
     * Set the order number
     *
     * @param string $orderNumber
     * @return $this
     */
    public function setOrderNumber(string $orderNumber): self;

    /**
     * Get the e-mail address of the order
     *
     * @return string
     */
    public function getEmail(): string;

    /**
     * Set the e-mail address of the order
     *
     * @param string $email
     * @return $this
     */
    public function setEmail(string $email): self;

    /**
     * Get the billing lastname of the order
     *
     * @return string|null
     */
    public function getLastname(): ?string;

    /**
     * Set the billing lastname of the order
     *
     * @param string|null $lastname
     * @return $this
     */
    public function setLastname(?string $lastname): self;

    /**
     * Get the billing postcode of the order
     *
     * @return string|null
     */
    public function getPostcode(): ?string;

    /**
     * Set the billing postcode of the order
     *
     * @param string|null $postcode
     * @return $this
     */
    public function setPostcode(?string $postcode): self;
}
