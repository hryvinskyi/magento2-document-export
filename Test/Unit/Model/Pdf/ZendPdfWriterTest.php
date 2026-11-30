<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Unit\Model\Pdf;

use Hryvinskyi\DocumentExport\Model\Pdf\LineWrapper;
use Hryvinskyi\DocumentExport\Model\Pdf\ZendPdfWriter;
use Hryvinskyi\DocumentExport\Test\Unit\Model\Pdf\Fake\HalfEmMeasure;
use Hryvinskyi\DocumentExport\Test\Unit\Model\Pdf\Fake\PdfDocumentFactoryFake;
use Hryvinskyi\DocumentExport\Test\Unit\Model\Pdf\Fake\StandardFontFake;
use PHPUnit\Framework\TestCase;

/**
 * The writer against a measure that makes every character half as wide as the size: a body line of the page's
 * 483 points holds 92 characters at 10.5 points, the label column of 140 points 26, the value column of 331
 * points 63. A page holds 40 paragraphs of one line (730 points over 18 points each), or 52 lines of one
 * paragraph (730 points over 14 points each).
 *
 * The document is read back with the PDF library; the text a page draws is read from its text operators, which a
 * standard font writes as plain string operands.
 */
class ZendPdfWriterTest extends TestCase
{
    /**
     * @var StandardFontFake
     */
    private StandardFontFake $fonts;

    protected function setUp(): void
    {
        $this->fonts = new StandardFontFake();
    }

    public function testAParagraphWiderThanThePageIsWrappedToItsWidth(): void
    {
        $words = array_map(static fn (int $i): string => sprintf('word%02d', $i), range(1, 30));
        $writer = $this->writer();

        $writer->paragraph(implode(' ', $words));

        self::assertSame([
            implode(' ', array_slice($words, 0, 13)),
            implode(' ', array_slice($words, 13, 13)),
            implode(' ', array_slice($words, 26)),
        ], $this->texts($writer->finish()));
    }

    public function testAParagraphLongerThanAPageGoesOnOverTheNextPagesWithEveryWordInOrder(): void
    {
        $words = array_map(static fn (int $i): string => sprintf('word%04d', $i), range(1, 1000));
        $writer = $this->writer();

        $writer->paragraph(implode(' ', $words));

        $pages = $this->pageTexts($writer->finish());
        self::assertGreaterThan(1, count($pages));
        self::assertNotContains([], $pages, 'Every page draws a part of the paragraph.');
        self::assertSame($words, explode(' ', implode(' ', array_merge(...$pages))));
    }

    public function testAPairDrawsTheLabelBesideItsValueEachWrappedInItsColumn(): void
    {
        $writer = $this->writer();

        $writer->pair(
            'What the visitor was shown at this revision',
            str_repeat('a', 63) . ' ' . str_repeat('b', 10)
        );

        self::assertSame([
            'What the visitor was shown',
            str_repeat('a', 63),
            'at this revision',
            str_repeat('b', 10),
        ], $this->texts($writer->finish()));
    }

    public function testABlockThatNoLongerFitsContinuesOnANewPage(): void
    {
        $writer = $this->writer();
        for ($i = 0; $i < 41; ++$i) {
            $writer->paragraph('Line ' . $i);
        }

        $pdf = $this->parse($writer->finish());

        self::assertCount(2, $pdf->pages);
    }

    public function testAHeadingAtTheFootOfAPageMovesToTheNextWithTheLineUnderIt(): void
    {
        $fits = $this->pageTexts($this->documentWithHeadingAfter(38));
        self::assertCount(1, $fits, 'There is room for the heading and a line under it.');
        self::assertSame(['History of this ID', 'The line under it'], array_slice($fits[0], -2));

        $moves = $this->pageTexts($this->documentWithHeadingAfter(39));
        self::assertCount(2, $moves);
        self::assertNotContains('History of this ID', $moves[0], 'The heading is not left alone at a page foot.');
        self::assertSame(['History of this ID', 'The line under it'], $moves[1]);
    }

    public function testPageStartsANewPage(): void
    {
        $writer = $this->writer();
        $writer->page();
        $writer->paragraph('One');
        $writer->page();
        $writer->paragraph('Two');

        self::assertCount(2, $this->parse($writer->finish())->pages);
    }

    public function testADocumentNothingWasDrawnOnHasOnePage(): void
    {
        $bytes = $this->writer()->finish();

        self::assertStringStartsWith('%PDF-', $bytes);
        self::assertCount(1, $this->parse($bytes)->pages);
    }

    public function testATextIsDrawnAsTextEvenWhenItSpellsAnOperator(): void
    {
        $writer = $this->writer();

        $writer->paragraph('a) Tj ET (b \\ c');

        self::assertSame(['a) Tj ET (b \\ c'], $this->texts($writer->finish()));
    }

    public function testTheFontIsLoadedOncePerDocument(): void
    {
        $writer = $this->writer();
        $writer->heading('Summary');
        $writer->paragraph('One');
        $writer->pair('Label', 'Value');
        $writer->finish();

        self::assertSame(1, $this->fonts->loads);
    }

    /**
     * The bytes of a document with the paragraphs and then a heading and a line under it
     *
     * @param int $paragraphs
     * @return string
     */
    private function documentWithHeadingAfter(int $paragraphs): string
    {
        $writer = $this->writer();
        for ($i = 0; $i < $paragraphs; ++$i) {
            $writer->paragraph('Line ' . $i);
        }
        $writer->heading('History of this ID');
        $writer->paragraph('The line under it');

        return $writer->finish();
    }

    /**
     * The document read back by the PDF library, which takes its source by reference
     *
     * @param string $bytes
     * @return \Zend_Pdf
     */
    private function parse(string $bytes): \Zend_Pdf
    {
        return \Zend_Pdf::parse($bytes);
    }

    private function writer(): ZendPdfWriter
    {
        return new ZendPdfWriter(
            new PdfDocumentFactoryFake(),
            $this->fonts,
            new HalfEmMeasure(),
            new LineWrapper()
        );
    }

    /**
     * The texts the document draws, in order, their string escapes undone
     *
     * @param string $bytes
     * @return list<string>
     */
    private function texts(string $bytes): array
    {
        preg_match_all('/\(((?:[^()\\\\]|\\\\.)*)\) Tj/s', $bytes, $matches);

        return array_map(
            static fn (string $text): string => (string) preg_replace('/\\\\(.)/s', '$1', $text),
            $matches[1]
        );
    }

    /**
     * The texts each page draws, page by page, read from the content streams of the page as the library parses it
     *
     * The parsed document is held while its pages are read: a page's streams are references the document resolves.
     *
     * @param string $bytes
     * @return list<list<string>>
     */
    private function pageTexts(string $bytes): array
    {
        $pages = [];
        $document = $this->parse($bytes);
        foreach ($document->pages as $page) {
            self::assertInstanceOf(\Zend_Pdf_Page::class, $page);
            $contents = $page->getPageDictionary()->__get('Contents');
            self::assertInstanceOf(\Zend_Pdf_Element_Array::class, $contents);
            $stream = '';
            foreach ($contents->items as $item) {
                self::assertInstanceOf(\Zend_Pdf_Element_Reference::class, $item);
                $value = $item->__get('value');
                self::assertIsString($value);
                $stream .= $value;
            }
            $pages[] = $this->texts($stream);
        }

        return $pages;
    }
}
