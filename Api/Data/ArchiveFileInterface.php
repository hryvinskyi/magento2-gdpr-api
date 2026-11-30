<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Data;

/**
 * An export archive opened for download: where the file is, and the name the person downloading it receives
 *
 * @api
 */
interface ArchiveFileInterface
{
    /**
     * Get the absolute path of the archive file
     *
     * @return string
     */
    public function getPath(): string;

    /**
     * Get the file name the download is offered under
     *
     * @return string Name such as personal-data-2026-01-31.zip, which names no subject
     */
    public function getDownloadName(): string;
}
