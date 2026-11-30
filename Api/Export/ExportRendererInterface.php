<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\GdprApi\Api\Export;

use Magento\Framework\Phrase;

/**
 * One format of an export archive, such as JSON, CSV, HTML or PDF
 *
 * @api
 */
interface ExportRendererInterface
{
    /**
     * Get the code of the format, as the store's configuration names it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the name of the format, for people
     *
     * @return Phrase
     */
    public function getLabel(): Phrase;

    /**
     * Render an export into the files it adds to the archive
     *
     * @param ExportDocumentInterface $document
     * @return array<string, string> Path inside the archive => file content. Every path matches
     *     ^[a-z0-9][a-z0-9_./-]*\z and holds no ".." segment
     */
    public function render(ExportDocumentInterface $document): array;
}
