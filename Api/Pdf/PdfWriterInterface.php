<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Api\Pdf;

/**
 * Draws one document, block after block from the top of a page down, and hands over its bytes at the end
 *
 * One writer makes one document: take a fresh one from PdfWriterFactoryInterface for every document. Every text is
 * drawn as text: nothing in it is read as markup or as a command. A text wider than its column is wrapped, a line
 * break in it starts a new line, and a block that no longer fits continues on a new page.
 *
 * @api
 */
interface PdfWriterInterface
{
    /**
     * Start a new page; drawing before any page was started starts one
     *
     * @return void
     */
    public function page(): void;

    /**
     * A heading over the blocks that follow it, kept on the page of the first line under it
     *
     * @param string $text
     * @return void
     */
    public function heading(string $text): void;

    /**
     * A label and its value side by side, the label in a narrow column on the left
     *
     * @param string $label
     * @param string $value
     * @return void
     */
    public function pair(string $label, string $value): void;

    /**
     * A paragraph over the whole width
     *
     * @param string $text
     * @return void
     */
    public function paragraph(string $text): void;

    /**
     * The document's bytes; a document nothing was drawn on still has one page
     *
     * @return string
     */
    public function finish(): string;
}
