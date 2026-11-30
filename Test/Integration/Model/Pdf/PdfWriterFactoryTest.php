<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DocumentExport\Test\Integration\Model\Pdf;

use Hryvinskyi\DocumentExport\Api\Pdf\PdfWriterFactoryInterface;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * The writer factory the container gives makes a fresh writer for every document, and its writers embed the
 * installation's Unicode font
 */
class PdfWriterFactoryTest extends TestCase
{
    public function testEveryWriterTheContainersFactoryMakesDrawsItsOwnDocumentInAnEmbeddedFont(): void
    {
        $factory = Bootstrap::getObjectManager()->get(PdfWriterFactoryInterface::class);
        self::assertInstanceOf(PdfWriterFactoryInterface::class, $factory);

        $first = $factory->create();
        $first->paragraph('Ада Лавлейс');
        $first->page();
        $first->paragraph('The second page');
        $second = $factory->create();
        $second->paragraph('The only page');
        $secondBytes = $second->finish();
        $firstBytes = $first->finish();

        self::assertCount(2, $this->pages($firstBytes));
        self::assertCount(1, $this->pages($secondBytes), 'The second writer starts a document of its own.');
        self::assertStringContainsString('/FontFile2', $secondBytes, 'The TrueType font is embedded.');
        self::assertStringContainsString('FreeSerif', $secondBytes);
    }

    /**
     * The pages of the document read back by the PDF library, which takes its source by reference
     *
     * @param string $bytes
     * @return array<mixed>
     */
    private function pages(string $bytes): array
    {
        return \Zend_Pdf::parse($bytes)->pages;
    }
}
