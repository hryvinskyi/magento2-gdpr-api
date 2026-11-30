<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * What a data-subject request asks the store to do with the subject's personal data
 *
 * - Export: hand the subject a copy of its data; nothing is changed.
 * - Erase: apply each entity's configured erasure method, deleting or anonymising the subject's records.
 * - Anonymise: anonymise every entity that can be anonymised, and delete every entity that can only be deleted.
 *
 * The values are stored with the request and travel as they are through every API.
 *
 * @api
 */
enum RequestType: string
{
    case Export = 'export';
    case Erase = 'erase';
    case Anonymise = 'anonymise';

    /**
     * Check whether the request removes or replaces the subject's data
     *
     * A subject has at most one open destructive request, whichever destructive type it is, besides at most one
     * open export. A destructive request made by the subject waits the store's delay before it runs.
     *
     * @return bool
     */
    public function isDestructive(): bool
    {
        return match ($this) {
            self::Export => false,
            self::Erase, self::Anonymise => true,
        };
    }
}
