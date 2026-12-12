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

namespace PhpOffice\PhpWordTests\Writer\Word2007\Element;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWordTests\TestHelperDOCX;

/**
 * Test class for PhpOffice\PhpWord\Writer\Word2007\Element subnamespace.
 */
class ChartTest extends \PHPUnit\Framework\TestCase
{
    private $outputEscapingEnabled;

    /**
     * Executed before each method of the class.
     */
    protected function setUp(): void
    {
        $this->outputEscapingEnabled = Settings::isOutputEscapingEnabled();
    }

    /**
     * Executed after each method of the class.
     */
    protected function tearDown(): void
    {
        Settings::setOutputEscapingEnabled($this->outputEscapingEnabled);
        TestHelperDOCX::clear();
    }

    /**
     * Test chart elements.
     */
    public function testChartElements(): void
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $style = [
            'width' => 5000000,
            'height' => 5000000,
            'showAxisLabels' => true,
            'showGridX' => true,
            'showGridY' => true,
            'showLegend' => false,
        ];

        $chartTypes = ['pie', 'doughnut', 'bar', 'line', 'area', 'scatter', 'radar'];
        $categories = ['A', 'B', 'C', 'D', 'E'];
        $series1 = [1, 3, 2, 5, 4];
        foreach ($chartTypes as $chartType) {
            $section->addChart($chartType, $categories, $series1, $style);
        }
        $colorArray = ['FFFFFF', '000000', 'FF0000', '00FF00', '0000FF'];
        $numColor = count($colorArray);
        $chart = $section->addChart('pie', $categories, $series1, $style);
        $chart->getStyle()->setColors($colorArray)->setTitle('3d chart')->set3d(true);
        $chart = $section->addChart('stacked_bar', $categories, $series1, $style);
        $chart->getStyle()->setColors($colorArray)->setShowLegend(true);
        $chart = $section->addChart('scatter', $categories, $series1, $style);
        $chart->getStyle()->setMajorTickPosition('cross');
        $section->addChart('scatter', $categories, $series1, $style, 'seriesname');

        $doc = TestHelperDOCX::getDocument($phpWord);

        $index = 0;
        foreach ($chartTypes as $chartType) {
            ++$index;
            $file = "word/charts/chart{$index}.xml";
            $path = "/c:chartSpace/c:chart/c:plotArea/c:{$chartType}Chart";
            self::assertTrue($doc->elementExists($path, $file), "chart type $chartType");
        }

        $index = 11;
        $file = "word/charts/chart{$index}.xml";
        $doc->setDefaultFile($file);
        $chartType = 'scatter';
        $path = "/c:chartSpace/c:chart/c:plotArea/c:{$chartType}Chart";
        self::assertEquals('seriesname', $doc->getElement($path . '/c:ser/c:tx/c:strRef/c:strCache/c:pt/c:v')->nodeValue);

        $index = 8;
        $file = "word/charts/chart{$index}.xml";
        $doc->setDefaultFile($file);
        $chartType = 'pie3D';
        $path = "/c:chartSpace/c:chart/c:plotArea/c:{$chartType}Chart";
        for ($idx = 0; $idx < $numColor; ++$idx) {
            $idxp1 = $idx + 1;
            $element = $path . "/c:ser/c:dPt[$idxp1]/c:spPr/a:solidFill/a:srgbClr";
            self::assertEquals($colorArray[$idx], $doc->getElementAttribute($element, 'val'), "pie3d chart idx=$idx");
        }

        $index = 9;
        $file = "word/charts/chart{$index}.xml";
        $doc->setDefaultFile($file);
        $chartType = 'bar';
        $path = "/c:chartSpace/c:chart/c:plotArea/c:{$chartType}Chart";
        for ($idxp1 = 1; $idxp1 < $numColor; ++$idxp1) {
            $idx = $idxp1; // stacked bar chart is shifted
            $element = $path . "/c:ser/c:dPt[$idxp1]/c:spPr/a:solidFill/a:srgbClr";
            self::assertEquals($colorArray[$idx - 1], $doc->getElementAttribute($element, 'val'), "bar chart idx=$idx");
        }
    }

    public function testChartEscapingEnabled(): void
    {
        Settings::setOutputEscapingEnabled(true);
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $style = [
            'width' => 5000000,
            'height' => 5000000,
            'showAxisLabels' => true,
            'showGridX' => true,
            'showGridY' => true,
            'showLegend' => false,
            'valueAxisTitle' => 'Values',
        ];
        $categories = ['A&B', 'C<D>', 'E', 'F', 'G'];
        $series1 = [1, 3, 2, 5, 4];
        $section->addChart('bar', $categories, $series1, $style);
        $doc = TestHelperDOCX::getDocument($phpWord);

        $index = 1;
        $file = "word/charts/chart{$index}.xml";
        $doc->setDefaultFile($file);
        $chartType = 'bar';
        $path = "/c:chartSpace/c:chart/c:plotArea/c:{$chartType}Chart/c:ser/c:cat/c:strLit";
        $element = "$path/c:pt[1]/c:v";
        self::assertEquals('A&B', $doc->getElement($element)->nodeValue);
        $element = "$path/c:pt[2]/c:v";
        self::assertEquals('C<D>', $doc->getElement($element)->nodeValue);
    }

    public function testChartEscapingDisabled(): void
    {
        Settings::setOutputEscapingEnabled(false);
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $style = [
            'width' => 5000000,
            'height' => 5000000,
            'showAxisLabels' => true,
            'showGridX' => true,
            'showGridY' => true,
            'showLegend' => false,
            'valueAxisTitle' => 'Values',
        ];
        $categories = ['A&amp;B', 'C&lt;D&gt;', 'E', 'F', 'G'];
        $series1 = [1, 3, 2, 5, 4];
        $section->addChart('bar', $categories, $series1, $style);
        $doc = TestHelperDOCX::getDocument($phpWord);

        $index = 1;
        $file = "word/charts/chart{$index}.xml";
        $doc->setDefaultFile($file);
        $chartType = 'bar';
        $path = "/c:chartSpace/c:chart/c:plotArea/c:{$chartType}Chart/c:ser/c:cat/c:strLit";
        $element = "$path/c:pt[1]/c:v";
        self::assertEquals('A&B', $doc->getElement($element)->nodeValue);
        $element = "$path/c:pt[2]/c:v";
        self::assertEquals('C<D>', $doc->getElement($element)->nodeValue);
    }

    /**
     * Chart title, series name and axis titles must honor output escaping too,
     * not just the category/value data points. Characters such as &, < and >
     * otherwise produce a corrupt chart part that Word cannot open.
     */
    public function testChartTitleSeriesNameAndAxisTitlesEscapingEnabled(): void
    {
        Settings::setOutputEscapingEnabled(true);
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $style = [
            'width' => 5000000,
            'height' => 5000000,
            'title' => 'Revenue R&D <2024>',
            'categoryAxisTitle' => 'Months & Weeks',
            'valueAxisTitle' => 'P&L <USD>',
        ];
        $categories = ['A', 'B', 'C'];
        $values = [1, 2, 3];
        $section->addChart('bar', $categories, $values, $style, 'Net & Gross <series>');

        // getDocument() loads the generated XML through DOM; a non-escaped value
        // would make the chart part malformed and fail to load here.
        $doc = TestHelperDOCX::getDocument($phpWord);
        $doc->setDefaultFile('word/charts/chart1.xml');

        self::assertEquals(
            'Revenue R&D <2024>',
            $doc->getElement('/c:chartSpace/c:chart/c:title/c:tx/c:rich/a:p/a:r/a:t')->nodeValue
        );
        self::assertEquals(
            'Net & Gross <series>',
            $doc->getElement('/c:chartSpace/c:chart/c:plotArea/c:barChart/c:ser/c:tx/c:strRef/c:strCache/c:pt/c:v')->nodeValue
        );
        self::assertEquals(
            'Months & Weeks',
            $doc->getElement('/c:chartSpace/c:chart/c:plotArea/c:catAx/c:title/c:tx/c:rich/a:p/a:r/a:t')->nodeValue
        );
        self::assertEquals(
            'P&L <USD>',
            $doc->getElement('/c:chartSpace/c:chart/c:plotArea/c:valAx/c:title/c:tx/c:rich/a:p/a:r/a:t')->nodeValue
        );
    }

    public function testValueAxisTitle(): void
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $style = [
            'width' => 5000000,
            'height' => 5000000,
            'showAxisLabels' => true,
            'showGridX' => true,
            'showGridY' => true,
            'showLegend' => false,
            'valueAxisTitle' => 'Values',
        ];
        $chartType = 'line';
        $categories = ['A', 'B', 'C', 'D', 'E'];
        $series1 = [1, 3, 2, 5, 4];
        $section->addChart($chartType, $categories, $series1, $style);
        $doc = TestHelperDOCX::getDocument($phpWord);

        $index = 1;
        $file = "word/charts/chart{$index}.xml";
        $doc->setDefaultFile($file);
        $chartType = 'line';
        $path = '/c:chartSpace/c:chart/c:plotArea';
        $element = "$path/c:{$chartType}Chart";
        self::assertTrue($doc->elementExists($path));
        $element = "$path/c:valAx";
        self::assertTrue($doc->elementExists($element));
        $element .= '/c:title/c:tx/c:rich/a:p/a:r/a:t';
        self::assertEquals('Values', $doc->getElement($element)->nodeValue);
    }

    public function testNoAxisLabels(): void
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $style = [
            'width' => 5000000,
            'height' => 5000000,
            'showAxisLabels' => false,
            'showGridX' => true,
            'showGridY' => true,
            'showLegend' => false,
            'valueAxisTitle' => 'Values',
        ];
        $chartType = 'line';
        $categories = ['A', 'B', 'C', 'D', 'E'];
        $series1 = [1, 3, 2, 5, 4];
        $section->addChart($chartType, $categories, $series1, $style);
        $doc = TestHelperDOCX::getDocument($phpWord);

        $index = 1;
        $file = "word/charts/chart{$index}.xml";
        $doc->setDefaultFile($file);
        $chartType = 'line';
        $path = '/c:chartSpace/c:chart/c:plotArea';
        $element = "$path/c:{$chartType}Chart";
        $element = "$path/c:valAx";
        $element .= '/c:tickLblPos';
        self::assertEquals('none', $doc->getElementAttribute($element, 'val'));
    }
}
