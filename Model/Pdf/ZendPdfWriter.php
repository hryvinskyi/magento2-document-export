<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Model\Pdf;

use Hryvinskyi\DocumentExport\Api\Pdf\PdfWriterInterface;

/**
 * Writes one document with the platform's PDF library on A4 pages, in one embedded Unicode font
 *
 * The writer keeps a cursor that moves down the page: every block is drawn under the one before, a line that would
 * cross the bottom margin goes to a new page, and a heading moves to a new page with the first line under it
 * rather than end a page. Texts are drawn as UTF-8 text runs, so a character in them never acts as a PDF operator.
 */
class ZendPdfWriter implements PdfWriterInterface
{
    private const PAGE_HEIGHT = 842.0;
    private const PAGE_WIDTH = 595.0;
    private const MARGIN = 56.0;

    private const BODY_SIZE = 10.5;
    private const BODY_LEADING = 14.0;
    private const HEADING_SIZE = 13.0;
    private const HEADING_LEADING = 18.0;
    private const HEADING_SPACE = 10.0;
    private const BLOCK_SPACE = 4.0;

    private const LABEL_WIDTH = 140.0;
    private const GUTTER = 12.0;

    private const ENCODING = 'UTF-8';

    /**
     * @var \Zend_Pdf|null the document, from the first page on
     */
    private ?\Zend_Pdf $document = null;

    /**
     * @var \Zend_Pdf_Page|null the page drawn on
     */
    private ?\Zend_Pdf_Page $page = null;

    /**
     * @var \Zend_Pdf_Resource_Font|null the font, loaded with the first page
     */
    private ?\Zend_Pdf_Resource_Font $font = null;

    /**
     * @var float the top of the next line, in points from the bottom of the page
     */
    private float $cursor = 0.0;

    /**
     * @param PdfDocumentFactoryInterface $documents
     * @param PdfFontsInterface $fonts
     * @param TextMeasureInterface $measure
     * @param LineWrapper $wrapper
     */
    public function __construct(
        private readonly PdfDocumentFactoryInterface $documents,
        private readonly PdfFontsInterface $fonts,
        private readonly TextMeasureInterface $measure,
        private readonly LineWrapper $wrapper
    ) {
    }

    /**
     * @inheritDoc
     */
    public function page(): void
    {
        $document = $this->document();
        $page = $document->newPage(\Zend_Pdf_Page::SIZE_A4);
        $document->pages[] = $page;
        $this->page = $page;
        $this->cursor = self::PAGE_HEIGHT - self::MARGIN;
    }

    /**
     * @inheritDoc
     */
    public function heading(string $text): void
    {
        $lines = $this->lines($text, self::HEADING_SIZE, $this->contentWidth());
        $space = $this->atTop() ? 0.0 : self::HEADING_SPACE;
        $this->room($space + count($lines) * self::HEADING_LEADING + self::BODY_LEADING);
        $this->cursor -= $this->atTop() ? 0.0 : $space;
        foreach ($lines as $line) {
            $this->draw($line, self::MARGIN, self::HEADING_SIZE);
            $this->cursor -= self::HEADING_LEADING;
        }
    }

    /**
     * @inheritDoc
     */
    public function pair(string $label, string $value): void
    {
        $valueX = self::MARGIN + self::LABEL_WIDTH + self::GUTTER;
        $labels = $this->lines($label, self::BODY_SIZE, self::LABEL_WIDTH);
        $values = $this->lines($value, self::BODY_SIZE, $this->contentWidth() - self::LABEL_WIDTH - self::GUTTER);
        $rows = max(count($labels), count($values));
        for ($row = 0; $row < $rows; ++$row) {
            $this->room(self::BODY_LEADING);
            $this->draw($labels[$row] ?? '', self::MARGIN, self::BODY_SIZE);
            $this->draw($values[$row] ?? '', $valueX, self::BODY_SIZE);
            $this->cursor -= self::BODY_LEADING;
        }
        $this->cursor -= self::BLOCK_SPACE;
    }

    /**
     * @inheritDoc
     */
    public function paragraph(string $text): void
    {
        foreach ($this->lines($text, self::BODY_SIZE, $this->contentWidth()) as $line) {
            $this->room(self::BODY_LEADING);
            $this->draw($line, self::MARGIN, self::BODY_SIZE);
            $this->cursor -= self::BODY_LEADING;
        }
        $this->cursor -= self::BLOCK_SPACE;
    }

    /**
     * @inheritDoc
     */
    public function finish(): string
    {
        if ($this->page === null) {
            $this->page();
        }

        return $this->document()->render();
    }

    /**
     * Start a new page unless the one drawn on has the height left
     *
     * @param float $height
     * @return void
     */
    private function room(float $height): void
    {
        if ($this->page === null || $this->cursor - $height < self::MARGIN) {
            $this->page();
        }
    }

    /**
     * Whether nothing was drawn on the page yet
     *
     * @return bool
     */
    private function atTop(): bool
    {
        return $this->page === null || $this->cursor >= self::PAGE_HEIGHT - self::MARGIN;
    }

    /**
     * Draw one line with its top at the cursor
     *
     * @param string $line
     * @param float $x
     * @param float $size
     * @return void
     */
    private function draw(string $line, float $x, float $size): void
    {
        if ($line === '' || $this->page === null) {
            return;
        }
        $this->page->setFont($this->font(), $size);
        $this->page->drawText($line, $x, $this->cursor - $size, self::ENCODING);
    }

    /**
     * The lines a text takes in a column at the size
     *
     * @param string $text
     * @param float $size
     * @param float $width
     * @return list<string>
     */
    private function lines(string $text, float $size, float $width): array
    {
        $font = $this->font();

        return $this->wrapper->wrap(
            $text,
            $width,
            fn (string $line): float => $this->measure->width($font, $size, $line)
        );
    }

    /**
     * The width between the margins
     *
     * @return float
     */
    private function contentWidth(): float
    {
        return self::PAGE_WIDTH - 2 * self::MARGIN;
    }

    /**
     * The document, created on first use
     *
     * @return \Zend_Pdf
     */
    private function document(): \Zend_Pdf
    {
        return $this->document ??= $this->documents->create();
    }

    /**
     * The font, loaded on first use
     *
     * @return \Zend_Pdf_Resource_Font
     */
    private function font(): \Zend_Pdf_Resource_Font
    {
        return $this->font ??= $this->fonts->unicode();
    }
}
