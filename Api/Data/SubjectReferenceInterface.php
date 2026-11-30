<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * How an operator names the subject of a new request: a customer id alone, or an e-mail address with its website,
 * optionally with the kind of subject meant
 *
 * - No kind: an address names the subject that holds it in the website, the account when one does.
 * - Kind "guest": an address names the guest of that address in the website, even when an account holds it there.
 * - Kind "customer": an account, by its id or by the address it holds; an address no account holds is refused.
 *
 * This is the input shape of the admin API, filled field by field from a request body, so it holds what the caller
 * sent and nothing is checked here. The service that takes it resolves it to a subject and refuses any other
 * combination.
 *
 * @api
 */
interface SubjectReferenceInterface
{
    /**
     * Get the id of the customer account
     *
     * @return int|null
     */
    public function getCustomerId(): ?int;

    /**
     * Set the id of the customer account
     *
     * @param int|null $customerId
     * @return $this
     */
    public function setCustomerId(?int $customerId): self;

    /**
     * Get the e-mail address
     *
     * @return string|null
     */
    public function getEmail(): ?string;

    /**
     * Set the e-mail address
     *
     * @param string|null $email
     * @return $this
     */
    public function setEmail(?string $email): self;

    /**
     * Get the website of the e-mail address
     *
     * @return int|null
     */
    public function getWebsiteId(): ?int;

    /**
     * Set the website of the e-mail address
     *
     * @param int|null $websiteId
     * @return $this
     */
    public function setWebsiteId(?int $websiteId): self;

    /**
     * Get the kind of subject meant
     *
     * @return string|null A SubjectKind value, or null to leave it to what the address is
     */
    public function getSubjectKind(): ?string;

    /**
     * Set the kind of subject meant
     *
     * @param string|null $subjectKind A SubjectKind value, or null to leave it to what the address is
     * @return $this
     */
    public function setSubjectKind(?string $subjectKind): self;
}
