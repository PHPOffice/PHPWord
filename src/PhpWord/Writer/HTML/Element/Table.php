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

namespace PhpOffice\PhpWord\Writer\HTML\Element;

use PhpOffice\PhpWord\Element\Cell;
use PhpOffice\PhpWord\Element\Row;
use PhpOffice\PhpWord\Writer\HTML\Style\Table as TableStyleWriter;

/**
 * Table element HTML writer.
 *
 * @since 0.10.0
 */
class Table extends AbstractElement
{
    /**
     * Write table.
     *
     * @return string
     */
    public function write()
    {
        if (!$this->element instanceof \PhpOffice\PhpWord\Element\Table) {
            return '';
        }

        $content = '';
        $rows = $this->element->getRows();
        $rowCount = count($rows);
        if ($rowCount > 0) {
            $content .= '<table' . $this->getTableStyle($this->element->getStyle()) . '>' . PHP_EOL;

            for ($i = 0; $i < $rowCount; ++$i) {
                $rowStyle = $rows[$i]->getStyle();
                $tblHeader = $rowStyle->isTblHeader();
                $content .= '<tr>' . PHP_EOL;
                $rowCells = $rows[$i]->getCells();
                $rowCellCount = count($rowCells);
                $gridColumn = 0;
                for ($j = 0; $j < $rowCellCount; ++$j) {
                    $cellStyle = $rowCells[$j]->getStyle();
                    $cellStyleCss = $this->getTableStyle($cellStyle);
                    $cellBgColor = $cellStyle->getBgColor();
                    $cellFgColor = null;
                    if ($cellBgColor && $cellBgColor !== 'auto') {
                        $red = hexdec(substr($cellBgColor, 0, 2));
                        $green = hexdec(substr($cellBgColor, 2, 2));
                        $blue = hexdec(substr($cellBgColor, 4, 2));
                        $cellFgColor = (($red * 0.299 + $green * 0.587 + $blue * 0.114) > 186) ? null : 'ffffff';
                    }
                    $cellColSpan = $cellStyle->getGridSpan();
                    $cellVMerge = $cellStyle->getVMerge();
                    // Ignore cells that are merged vertically with previous rows
                    if ($cellVMerge !== 'continue') {
                        $continuations = $cellVMerge === 'restart' ? $this->getContinuations($rows, $i, $gridColumn) : [];
                        $cellRowSpan = 1 + count($continuations);
                        $cellTag = $tblHeader ? 'th' : 'td';
                        $cellColSpanAttr = (is_numeric($cellColSpan) && ($cellColSpan > 1) ? " colspan=\"{$cellColSpan}\"" : '');
                        $cellRowSpanAttr = ($cellRowSpan > 1 ? " rowspan=\"{$cellRowSpan}\"" : '');
                        $cellBgColorAttr = (empty($cellBgColor) ? '' : " bgcolor=\"#{$cellBgColor}\"");
                        $cellFgColorAttr = (empty($cellFgColor) ? '' : " color=\"#{$cellFgColor}\"");
                        $content .= "<{$cellTag}{$cellStyleCss}{$cellColSpanAttr}{$cellRowSpanAttr}{$cellBgColorAttr}{$cellFgColorAttr}>" . PHP_EOL;
                        $writer = new Container($this->parentWriter, $rowCells[$j]);
                        $content .= $writer->write();
                        foreach ($continuations as $cell) {
                            $writer = new Container($this->parentWriter, $cell);
                            $content .= $writer->write();
                        }
                        $content .= "</{$cellTag}>" . PHP_EOL;
                    }
                    $gridColumn += $cellColSpan ?? 1;
                }
                $content .= '</tr>' . PHP_EOL;
            }
            $content .= '</table>' . PHP_EOL;
        }

        return $content;
    }

    /**
     * Translates Table style in CSS equivalent.
     *
     * @param null|\PhpOffice\PhpWord\Style\Cell|\PhpOffice\PhpWord\Style\Table|string $tableStyle
     */
    private function getTableStyle($tableStyle = null): string
    {
        if ($tableStyle == null) {
            return '';
        }
        if (is_string($tableStyle)) {
            return ' class="' . $tableStyle . '"';
        }

        $styleWriter = new TableStyleWriter($tableStyle);
        $style = $styleWriter->write();
        if ($style === '') {
            return '';
        }

        return ' style="' . $style . '"';
    }

    /**
     * Use the same consecutive cells for the rowspan and the merged content.
     *
     * @param Row[] $rows
     *
     * @return Cell[]
     */
    private function getContinuations(array $rows, int $rowIndex, int $gridColumn): array
    {
        $cells = [];
        $rowCount = count($rows);
        for ($i = $rowIndex + 1; $i < $rowCount; ++$i) {
            $cell = $this->getCellAtGridColumn($rows[$i], $gridColumn);
            if ($cell === null || $cell->getStyle()->getVMerge() !== 'continue') {
                break;
            }
            $cells[] = $cell;
        }

        return $cells;
    }

    /**
     * A colspan in a preceding cell can change the cell index between rows.
     */
    private function getCellAtGridColumn(Row $row, int $column): ?Cell
    {
        foreach ($row->getCells() as $cell) {
            if ($column === 0) {
                return $cell;
            }
            $column -= $cell->getStyle()->getGridSpan() ?? 1;
            if ($column < 0) {
                break;
            }
        }

        return null;
    }
}
