<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * The person whose personal data a request is about: a customer account, or a guest e-mail address in one website
 *
 * A subject is a value: it is valid from the moment it exists, and it never changes. Only the subject factory and
 * the subject resolver hand one out.
 *
 * @api
 */
interface SubjectInterface
{
    /**
     * Get the kind of subject, which decides the records it covers
     *
     * @return SubjectKind
     */
    public function getKind(): SubjectKind;

    /**
     * Get the id of the subject's customer account
     *
     * @return int|null Positive id for a customer subject, null for a guest subject
     */
    public function getCustomerId(): ?int;

    /**
     * Get the subject's e-mail address
     *
     * @return string Trimmed, lower-case address
     */
    public function getEmail(): string;

    /**
     * Get the website the subject belongs to
     *
     * @return int Website id, 0 or more
     */
    public function getWebsiteId(): int;
}
