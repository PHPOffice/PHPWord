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

namespace PhpOffice\PhpWordTests\Writer\HTML\Element;

use DOMXPath;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\VerticalJc;
use PhpOffice\PhpWord\Style;
use PhpOffice\PhpWordTests\Writer\HTML\Helper;
use PHPUnit\Framework\TestCase;

class TableTest extends TestCase
{
    /**
     * Tests writing table with border styles.
     */
    public function testWriteTableBorders(): void
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $bsnone = ['borderStyle' => 'none'];
        $table1 = $section->addTable($bsnone);
        $row1 = $table1->addRow();
        $row1->addCell(null, $bsnone)->addText('Row 1 Cell 1');
        $row1->addCell(null, $bsnone)->addText('Row 1 Cell 2');
        $row2 = $table1->addRow();
        $row2->addCell(null, $bsnone)->addText('Row 2 Cell 1');
        $row2->addCell(null, $bsnone)->addText('Row 2 Cell 2');

        $table1 = $section->addTable();
        $row1 = $table1->addRow();
        $row1->addCell()->addText('Row 1 Cell 1');
        $row1->addCell()->addText('Row 1 Cell 2');
        $row2 = $table1->addRow();
        $row2->addCell()->addText('Row 2 Cell 1');
        $row2->addCell()->addText('Row 2 Cell 2');

        $bstyle = ['borderStyle' => 'dashed', 'borderColor' => 'red'];
        $table1 = $section->addTable($bstyle);
        $row1 = $table1->addRow();
        $row1->addCell(null, $bstyle)->addText('Row 1 Cell 1');
        $row1->addCell(null, $bstyle)->addText('Row 1 Cell 2');
        $row2 = $table1->addRow();
        $row2->addCell(null, $bstyle)->addText('Row 2 Cell 1');
        $row2->addCell(null, $bstyle)->addText('Row 2 Cell 2');

        $bstyle = [
            'borderTopStyle' => 'dotted',
            'borderLeftStyle' => 'dashed',
            'borderRightStyle' => 'dashed',
            'borderBottomStyle' => 'dotted',
            'borderTopColor' => 'blue',
            'borderLeftColor' => 'green',
            'borderRightColor' => 'green',
            'borderBottomColor' => 'blue',
        ];
        $table1 = $section->addTable($bstyle);
        $row1 = $table1->addRow();
        $row1->addCell(null, $bstyle)->addText('Row 1 Cell 1');
        $row1->addCell(null, $bstyle)->addText('Row 1 Cell 2');
        $row2 = $table1->addRow();
        $row2->addCell(null, $bstyle)->addText('Row 2 Cell 1');
        $row2->addCell(null, $bstyle)->addText('Row 2 Cell 2');

        $bstyle = ['borderStyle' => 'solid', 'borderSize' => 5];
        $table1 = $section->addTable($bstyle);
        $row1 = $table1->addRow();
        $row1->addCell(null, $bstyle)->addText('Row 1 Cell 1');
        $row1->addCell(null, $bstyle)->addText('Row 1 Cell 2');
        $row2 = $table1->addRow();
        $row2->addCell(null, $bstyle)->addText('Row 2 Cell 1');
        $row2->addCell(null, $bstyle)->addText('Row 2 Cell 2');

        $phpWord->addTableStyle('tstyle', ['borderStyle' => 'solid', 'borderSize' => 5]);
        $table1 = $section->addTable('tstyle');
        $row1 = $table1->addRow();
        $row1->addCell(null, 'tstyle')->addText('Row 1 Cell 1');
        $row1->addCell(null, 'tstyle')->addText('Row 1 Cell 2');
        $row2 = $table1->addRow();
        $row2->addCell(null, 'tstyle')->addText('Row 2 Cell 1');
        $row2->addCell(null, 'tstyle')->addText('Row 2 Cell 2');

        $dom = Helper::getAsHTML($phpWord);
        $xpath = new DOMXPath($dom);

        $cssnone = 'border-top-style: none;'
            . ' border-left-style: none;'
            . ' border-bottom-style: none;'
            . ' border-right-style: none;';
        self::assertEquals("table-layout: auto; $cssnone", Helper::getTextContent($xpath, '/html/body/div/table[1]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[1]/tr[1]/td[1]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[1]/tr[1]/td[2]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[1]/tr[2]/td[1]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[1]/tr[2]/td[2]', 'style'));

        self::assertEmpty(Helper::getNamedItem($xpath, '/html/body/div/table[2]', 'style'));
        self::assertEmpty(Helper::getNamedItem($xpath, '/html/body/div/table[2]/tr[1]/td[1]', 'style'));
        self::assertEmpty(Helper::getNamedItem($xpath, '/html/body/div/table[2]/tr[1]/td[2]', 'style'));
        self::assertEmpty(Helper::getNamedItem($xpath, '/html/body/div/table[2]/tr[2]/td[1]', 'style'));
        self::assertEmpty(Helper::getNamedItem($xpath, '/html/body/div/table[2]/tr[2]/td[2]', 'style'));

        $cssnone = 'border-top-style: dashed;'
            . ' border-top-color: red;'
            . ' border-left-style: dashed;'
            . ' border-left-color: red;'
            . ' border-bottom-style: dashed;'
            . ' border-bottom-color: red;'
            . ' border-right-style: dashed;'
            . ' border-right-color: red;';
        self::assertEquals("table-layout: auto; $cssnone", Helper::getTextContent($xpath, '/html/body/div/table[3]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[3]/tr[1]/td[1]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[3]/tr[1]/td[2]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[3]/tr[2]/td[1]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[3]/tr[2]/td[2]', 'style'));

        $cssnone = 'border-top-style: dotted;'
            . ' border-top-color: blue;'
            . ' border-left-style: dashed;'
            . ' border-left-color: green;'
            . ' border-bottom-style: dotted;'
            . ' border-bottom-color: blue;'
            . ' border-right-style: dashed;'
            . ' border-right-color: green;';
        self::assertEquals("table-layout: auto; $cssnone", Helper::getTextContent($xpath, '/html/body/div/table[4]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[4]/tr[1]/td[1]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[4]/tr[1]/td[2]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[4]/tr[2]/td[1]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[4]/tr[2]/td[2]', 'style'));

        $cssnone = 'border-top-style: solid;'
            . ' border-top-width: 0.25pt;'
            . ' border-left-style: solid;'
            . ' border-left-width: 0.25pt;'
            . ' border-bottom-style: solid;'
            . ' border-bottom-width: 0.25pt;'
            . ' border-right-style: solid;'
            . ' border-right-width: 0.25pt;';
        self::assertEquals("table-layout: auto; $cssnone", Helper::getTextContent($xpath, '/html/body/div/table[5]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[5]/tr[1]/td[1]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[5]/tr[1]/td[2]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[5]/tr[2]/td[1]', 'style'));
        self::assertEquals($cssnone, Helper::getTextContent($xpath, '/html/body/div/table[5]/tr[2]/td[2]', 'style'));

        self::assertEmpty(Helper::getNamedItem($xpath, '/html/body/div/table[6]', 'style'));
        self::assertEquals('tstyle', Helper::getTextContent($xpath, '/html/body/div/table[6]', 'class'));
        $style = Helper::getTextContent($xpath, '/html/head/style');
        self::assertNotFalse(preg_match('/^[.]tstyle[^\\r\\n]*/m', $style, $matches));
        self::assertEquals(".tstyle {table-layout: auto; $cssnone}", $matches[0] ?? '');
    }

    public function testWriteTableCellVAlign(): void
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $table = $section->addTable();
        $row = $table->addRow();

        $cell = $row->addCell();
        $cell->addText('top text');
        $cell->getStyle()->setVAlign(VerticalJc::TOP);

        $cell = $row->addCell();
        $cell->addText('bottom text');
        $cell->getStyle()->setVAlign(VerticalJc::BOTTOM);

        $cell = $row->addCell();
        $cell->addText('no vAlign');
        $cell->getStyle()->setVAlign(VerticalJc::BOTTOM);
        $cell->getStyle()->setVAlign();

        $dom = Helper::getAsHTML($phpWord);
        $xpath = new DOMXPath($dom);

        $cell1Style = Helper::getTextContent($xpath, '//table/tr/td[1]', 'style');
        $cell2Style = Helper::getTextContent($xpath, '//table/tr/td[2]', 'style');
        self::assertSame('vertical-align: top;', $cell1Style);
        self::assertSame('vertical-align: bottom;', $cell2Style);

        $cell3Query = $xpath->query('//table/tr/td[3]');
        self::assertNotFalse($cell3Query);
        self::assertCount(1, $cell3Query);

        /** @phpstan-ignore property.notFound */
        $cell3Style = $cell3Query->item(0)->attributes->getNamedItem('style');
        self::assertNull($cell3Style);
    }

    public function testVerticalMergeStopsAtNextRestart(): void
    {
        $phpWord = new PhpWord();
        $table = $phpWord->addSection()->addTable();
        foreach (['first', 'second'] as $name) {
            $table->addRow()->addCell(null, ['vMerge' => 'restart'])->addText($name);
            $table->addRow()->addCell(null, ['vMerge' => 'continue']);
        }

        $xpath = new DOMXPath(Helper::getAsHTML($phpWord));
        self::assertSame('2', Helper::getTextContent($xpath, '//tr[1]/td', 'rowspan'));
        self::assertSame('2', Helper::getTextContent($xpath, '//tr[3]/td', 'rowspan'));
    }

    public function testVerticalMergeFollowsGridColumnAfterColspan(): void
    {
        $phpWord = new PhpWord();
        $table = $phpWord->addSection()->addTable();
        $row = $table->addRow();
        $row->addCell(null, ['gridSpan' => 2]);
        $row->addCell(null, ['vMerge' => 'restart'])->addText('start');
        $row = $table->addRow();
        $row->addCell();
        $row->addCell()->addText('neighbor');
        $row->addCell(null, ['vMerge' => 'continue'])->addText('continued');
        $table->addRow()->addCell(null, ['gridSpan' => 3])->addText('footer');

        $xpath = new DOMXPath(Helper::getAsHTML($phpWord));
        self::assertSame('2', Helper::getTextContent($xpath, '//tr[1]/td[2]', 'rowspan'));
        self::assertSame('continued', Helper::getTextContent($xpath, '//tr[1]/td[2]/p[2]'));
        self::assertSame('neighbor', Helper::getTextContent($xpath, '//tr[2]/td[2]/p'));
        self::assertSame('footer', Helper::getTextContent($xpath, '//tr[3]/td/p'));
    }

    public function testWriteTableCellVMerge(): void
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $table = $section->addTable();

        $cell = $table->addRow()->addCell();
        $cell->addText('text');
        $cell->getStyle()->setVMerge(Style\Cell::VMERGE_RESTART);

        $cell = $table->addRow()->addCell();
        $cell->getStyle()->setVMerge(Style\Cell::VMERGE_CONTINUE);

        $cell = $table->addRow()->addCell();
        $cell->addText('no vMerge');
        $cell->getStyle()->setVMerge(Style\Cell::VMERGE_CONTINUE);
        $cell->getStyle()->setVMerge();

        $dom = Helper::getAsHTML($phpWord);
        $xpath = new DOMXPath($dom);

        $cell1Style = Helper::getTextContent($xpath, '//table/tr[1]/td[1]', 'rowspan');
        self::assertSame('2', $cell1Style);

        $cell3Query = $xpath->query('//table/tr[3]/td[1]');
        self::assertNotFalse($cell3Query);
        self::assertCount(1, $cell3Query);
        /** @phpstan-ignore property.notFound */
        self::assertNull($cell3Query->item(0)->attributes->getNamedItem('rowspan'));
    }
}
