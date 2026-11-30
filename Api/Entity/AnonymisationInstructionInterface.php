<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Entity;

/**
 * Which fields of one entity to anonymise, and the value that replaces each one
 *
 * The replacement for a field depends only on the request, the entity, the record and the field, so a repeated run
 * writes the same values, and two different records or fields receive different values.
 *
 * @api
 */
interface AnonymisationInstructionInterface
{
    /**
     * Get the id of the request, or of the age-based run, the anonymisation belongs to
     *
     * @return string
     */
    public function getRequestId(): string;

    /**
     * Get the code of the entity whose fields are anonymised
     *
     * @return string
     */
    public function getEntityCode(): string;

    /**
     * Get the website whose records are concerned
     *
     * @return int|null The subject's website for a request, the run's website for age-based anonymisation, or null
     *     for every website
     */
    public function getWebsiteId(): ?int;

    /**
     * Check whether the field is to be anonymised
     *
     * @param string $fieldCode Field code, as the entity's description names it
     * @return bool
     */
    public function includes(string $fieldCode): bool;

    /**
     * Get the anonymised value of a field of one record
     *
     * @param string $fieldCode Field code, as the entity's description names it
     * @param string|int|float|null $value The field's current value
     * @param string $recordKey Stable key of the record within the entity, such as its row id
     * @return string|int|float|null Replacement value; null for a null value
     * @throws \LogicException When the instruction does not include the field
     */
    public function replacement(
        string $fieldCode,
        string|int|float|null $value,
        string $recordKey
    ): string|int|float|null;

    /**
     * Get the anonymised value of a value held inside a field, as a field of another type would be anonymised
     *
     * For a field that holds structured data, such as the details a payment gateway sent back, whose parts are of
     * different field types. The replacement is made by the strategy of the given field type, with the seed of the
     * request, the entity, the record key and the field, so it is the same on every run and keyed by the store's
     * secret.
     *
     * @param string $fieldCode Field code of the field that holds the value, as the entity's description names it
     * @param string $fieldType Field type code whose strategy replaces the value
     * @param string|int|float|null $value The value held inside the field
     * @param string $recordKey Stable key of the value within the entity, such as its row id and its path in the field
     * @return string|int|float|null Replacement value; null for a null value
     * @throws \LogicException When the instruction does not include the field
     * @throws \InvalidArgumentException When no installed module anonymises the field type
     */
    public function replacementAs(
        string $fieldCode,
        string $fieldType,
        string|int|float|null $value,
        string $recordKey
    ): string|int|float|null;
}
