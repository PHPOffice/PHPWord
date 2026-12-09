<?php

/**
 * This file is part of PHPWord - A pure PHP library for reading and writing
 * word processing documents.
 *
 * PHPWord is free software distributed under the terms of the GNU Lesser
 * General Public License version 3 as published by the Free Software Foundation.
 *
 * For the full copyright and license information, please read the LICENSE
 * file that was distributed with this source code. For the full list of
 * contributors, visit https://github.com/PHPOffice/PHPWord/contributors.
 *
 * @see         https://github.com/PHPOffice/PHPWord
 *
 * @license     http://www.gnu.org/licenses/lgpl.txt LGPL version 3
 */

namespace PhpOffice\PhpWordTests\Reader\Word2007;

use PhpOffice\PhpWord\Element\AbstractContainer;
use PhpOffice\PhpWord\Element\Footer;
use PhpOffice\PhpWord\Element\Header;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PHPUnit\Framework\TestCase;
use ZipArchive;

/**
 * Test class for reading the headers and footers of sections.
 *
 * @coversDefaultClass \PhpOffice\PhpWord\Reader\Word2007\Document
 */
class HeaderFooterTest extends TestCase
{
    private const NAMESPACES = 'xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"';

    private const REL_TYPE = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/';

    /**
     * @var string
     */
    private $file;

    protected function setUp(): void
    {
        $this->file = PHPWORD_TEST_TEMP_DIR . DIRECTORY_SEPARATOR . 'header-footer.docx';
    }

    protected function tearDown(): void
    {
        if (is_file($this->file)) {
            unlink($this->file);
        }
    }

    /**
     * Every section points to the same header and footer, as Word writes them.
     */
    public function testSectionsSharingHeaderAndFooter(): void
    {
        $sectionCount = 5;
        $references = '<w:headerReference w:type="default" r:id="rIdHeader"/><w:footerReference w:type="default" r:id="rIdFooter"/>';

        $phpWord = $this->loadDocument(
            array_fill(0, $sectionCount, $references),
            [
                'rIdHeader' => ['header', 'header1.xml', $this->headerFooterXml('hdr', 'Shared header', true)],
                'rIdFooter' => ['footer', 'footer1.xml', $this->headerFooterXml('ftr', 'Shared footer')],
            ]
        );

        $sections = $phpWord->getSections();
        self::assertCount($sectionCount, $sections);

        $seenHeaders = [];
        $seenFooters = [];
        foreach ($sections as $section) {
            $headers = $section->getHeaders();
            $footers = $section->getFooters();
            self::assertCount(1, $headers);
            self::assertCount(1, $footers);

            $header = $headers[1];
            $footer = $footers[1];
            self::assertInstanceOf(Header::class, $header);
            self::assertInstanceOf(Footer::class, $footer);
            self::assertSame(Header::AUTO, $header->getType());
            self::assertSame(Footer::AUTO, $footer->getType());
            self::assertSame($section->getSectionId(), $header->getSectionId());
            self::assertSame($section->getSectionId(), $footer->getSectionId());

            self::assertCount(2, $header->getElements());
            self::assertSame('Shared header', $this->firstText($header));
            self::assertInstanceOf(Table::class, $header->getElements()[1]);
            self::assertCount(1, $footer->getElements());
            self::assertSame('Shared footer', $this->firstText($footer));

            foreach ($seenHeaders as $seenHeader) {
                self::assertNotSame($seenHeader, $header);
                self::assertNotSame($seenHeader->getElements()[0], $header->getElements()[0]);
            }
            foreach ($seenFooters as $seenFooter) {
                self::assertNotSame($seenFooter, $footer);
            }
            $seenHeaders[] = $header;
            $seenFooters[] = $footer;
        }
    }

    /**
     * Each section has a header and footer of its own.
     */
    public function testSectionsWithTheirOwnHeaderAndFooter(): void
    {
        $sectionReferences = [];
        $parts = [];
        for ($i = 1; $i <= 3; ++$i) {
            $sectionReferences[] = "<w:headerReference w:type=\"default\" r:id=\"rIdHeader{$i}\"/><w:footerReference w:type=\"default\" r:id=\"rIdFooter{$i}\"/>";
            $parts["rIdHeader{$i}"] = ['header', "header{$i}.xml", $this->headerFooterXml('hdr', "Header {$i}")];
            $parts["rIdFooter{$i}"] = ['footer', "footer{$i}.xml", $this->headerFooterXml('ftr', "Footer {$i}")];
        }

        $phpWord = $this->loadDocument($sectionReferences, $parts);

        $sections = $phpWord->getSections();
        self::assertCount(3, $sections);
        foreach ($sections as $index => $section) {
            $number = $index + 1;
            self::assertCount(1, $section->getHeaders());
            self::assertCount(1, $section->getFooters());
            self::assertSame("Header {$number}", $this->firstText($section->getHeaders()[1]));
            self::assertSame("Footer {$number}", $this->firstText($section->getFooters()[1]));
        }
    }

    /**
     * Sections share default, first page and even page headers, and a section reuses
     * one of them with a header of its own.
     */
    public function testSectionsSharingFirstAndEvenPageHeaders(): void
    {
        $shared = '<w:headerReference w:type="default" r:id="rIdDefault"/>'
            . '<w:headerReference w:type="first" r:id="rIdFirst"/>'
            . '<w:headerReference w:type="even" r:id="rIdEven"/>'
            . '<w:footerReference w:type="default" r:id="rIdFooter"/>'
            . '<w:titlePg/>';
        $mixed = '<w:headerReference w:type="default" r:id="rIdOwn"/>'
            . '<w:headerReference w:type="first" r:id="rIdFirst"/>'
            . '<w:footerReference w:type="default" r:id="rIdFooter"/>'
            . '<w:titlePg/>';

        $phpWord = $this->loadDocument(
            [$shared, $mixed, $shared],
            [
                'rIdDefault' => ['header', 'header1.xml', $this->headerFooterXml('hdr', 'Default header')],
                'rIdFirst' => ['header', 'header2.xml', $this->headerFooterXml('hdr', 'First page header')],
                'rIdEven' => ['header', 'header3.xml', $this->headerFooterXml('hdr', 'Even page header')],
                'rIdOwn' => ['header', 'header4.xml', $this->headerFooterXml('hdr', 'Own header')],
                'rIdFooter' => ['footer', 'footer1.xml', $this->headerFooterXml('ftr', 'Footer')],
            ]
        );

        $sections = $phpWord->getSections();
        self::assertCount(3, $sections);

        $expected = [
            [Header::AUTO => 'Default header', Header::FIRST => 'First page header', Header::EVEN => 'Even page header'],
            [Header::AUTO => 'Own header', Header::FIRST => 'First page header'],
            [Header::AUTO => 'Default header', Header::FIRST => 'First page header', Header::EVEN => 'Even page header'],
        ];
        foreach ($sections as $index => $section) {
            self::assertTrue($section->hasDifferentFirstPage());
            self::assertSame($expected[$index], $this->headerTextsByType($section));
            self::assertCount(1, $section->getFooters());
            self::assertSame('Footer', $this->firstText($section->getFooters()[1]));
        }
    }

    /**
     * Writes a document whose sections have the given header and footer references, and loads it.
     *
     * @param string[] $sectionReferences header and footer references of each section
     * @param array<string, array{string, string, string}> $parts relationship type, file name and content of each part, by relationship id
     */
    private function loadDocument(array $sectionReferences, array $parts): PhpWord
    {
        $body = '';
        $lastIndex = count($sectionReferences) - 1;
        foreach ($sectionReferences as $index => $references) {
            $number = $index + 1;
            $sectPr = "<w:sectPr>{$references}<w:pgSz w:w=\"11906\" w:h=\"16838\"/></w:sectPr>";
            if ($index < $lastIndex) {
                $body .= "<w:p><w:pPr>{$sectPr}</w:pPr><w:r><w:t>Section {$number}</w:t></w:r></w:p>";
            } else {
                $body .= "<w:p><w:r><w:t>Section {$number}</w:t></w:r></w:p>{$sectPr}";
            }
        }

        $relationships = '';
        foreach ($parts as $rId => [$type, $target]) {
            $relationships .= '<Relationship Id="' . $rId . '" Type="' . self::REL_TYPE . $type . '" Target="' . $target . '"/>';
        }

        $zip = new ZipArchive();
        $zip->open($this->file, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString(
            '_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="' . self::REL_TYPE . 'officeDocument" Target="word/document.xml"/>'
            . '</Relationships>'
        );
        $zip->addFromString(
            'word/_rels/document.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $relationships . '</Relationships>'
        );
        $zip->addFromString(
            'word/document.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document ' . self::NAMESPACES . '><w:body>' . $body . '</w:body></w:document>'
        );
        foreach ($parts as [, $target, $content]) {
            $zip->addFromString('word/' . $target, $content);
        }
        $zip->close();

        return IOFactory::load($this->file, 'Word2007');
    }

    private function headerFooterXml(string $rootElement, string $text, bool $withTable = false): string
    {
        $table = $withTable ? '<w:tbl><w:tr><w:tc><w:p><w:r><w:t>Cell</w:t></w:r></w:p></w:tc></w:tr></w:tbl>' : '';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . "<w:{$rootElement} " . self::NAMESPACES . '>'
            . "<w:p><w:r><w:t>{$text}</w:t></w:r></w:p>{$table}"
            . "</w:{$rootElement}>";
    }

    private function firstText(AbstractContainer $container): string
    {
        $elements = $container->getElements();
        self::assertNotEmpty($elements);
        self::assertInstanceOf(TextRun::class, $elements[0]);

        return $elements[0]->getText();
    }

    /**
     * @return array<string, string>
     */
    private function headerTextsByType(Section $section): array
    {
        $texts = [];
        foreach ($section->getHeaders() as $header) {
            $texts[$header->getType()] = $this->firstText($header);
        }

        return $texts;
    }
}
