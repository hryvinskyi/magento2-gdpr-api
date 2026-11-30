<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Entity;

use Hryvinskyi\GdprApi\Api\Data\ErasureMethod;
use Magento\Framework\Phrase;

/**
 * What one kind of personal data is: its code, its name, its place in a run, and the fields it can anonymise
 *
 * @api
 */
interface EntityDescriptionInterface
{
    /**
     * Place of the customer account in a run
     *
     * The account runs last, because the other entities reach the subject's rows through it and an erase deletes it.
     * Every other entity sorts below this value: the provider pool refuses, on its first use, any other provider
     * sorted at or above it.
     */
    public const ACCOUNT_SORT_ORDER = 1000;

    /**
     * Get the code of the entity, unique across every provider
     *
     * @return string Code matching ^[a-z][a-z0-9_]{0,63}\z
     */
    public function getCode(): string;

    /**
     * Get the name of the entity, for people
     *
     * @return Phrase
     */
    public function getLabel(): Phrase;

    /**
     * Get the entity's place in a run: entities run in ascending order, and the customer account runs last
     *
     * @return int Below ACCOUNT_SORT_ORDER for every entity but the customer account, which takes that value
     */
    public function getSortOrder(): int;

    /**
     * Get every field the entity's anonymiser can replace, with the anonymisation strategy each one uses
     *
     * @return array<string, string> Field code => field type code (email, name, phone, address, ip, free_text,
     *     date_of_birth, or a type another module contributes)
     */
    public function getFieldTypes(): array;

    /**
     * Get the fields anonymised when the store has not chosen others
     *
     * @return list<string> Field codes, each a key of getFieldTypes()
     */
    public function getDefaultFields(): array;

    /**
     * Get the method an erase request applies when the store has not chosen one
     *
     * @return ErasureMethod
     */
    public function getDefaultMethod(): ErasureMethod;
}
