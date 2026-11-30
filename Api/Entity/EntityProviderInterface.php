<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Entity;

/**
 * One module's contribution of a kind of personal data: its description, how to read it, and how it may be erased
 *
 * Every entity can be exported. A part that is null is not supported, and the engine never asks the entity for it:
 * an entity without a deleter is never deleted, one without an anonymiser is never anonymised.
 *
 * @api
 */
interface EntityProviderInterface
{
    /**
     * Get the description of the entity
     *
     * @return EntityDescriptionInterface
     */
    public function getDescription(): EntityDescriptionInterface;

    /**
     * Get the reader of a subject's records
     *
     * @return SubjectExporterInterface
     */
    public function getExporter(): SubjectExporterInterface;

    /**
     * Get the deleter of a subject's records
     *
     * @return SubjectDeleterInterface|null Null when the entity's records are never deleted
     */
    public function getDeleter(): ?SubjectDeleterInterface;

    /**
     * Get the anonymiser of a subject's records
     *
     * @return SubjectAnonymiserInterface|null Null when the entity's records cannot be anonymised
     */
    public function getAnonymiser(): ?SubjectAnonymiserInterface;

    /**
     * Get the anonymiser of records older than the store keeps them
     *
     * @return AgedRecordAnonymiserInterface|null Null when the entity has no age-based anonymisation
     */
    public function getAgedRecordAnonymiser(): ?AgedRecordAnonymiserInterface;
}
