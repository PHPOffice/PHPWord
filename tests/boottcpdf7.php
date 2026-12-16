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
 * contributors, visit https://github.com/PHPOffice/PHPWord/contributors. test bootstrap
 *
 * @see         https://github.com/PHPOffice/PHPWord
 *
 * @license     http://www.gnu.org/licenses/lgpl.txt LGPL version 3
 */
if (!defined('K_PATH_FONTS')) {
    $path1 = __DIR__ . '/..'
        . '/vendor/tecnickcom/tc-lib-pdf-font';
    $realpath1 = realpath($path1);
    if ($realpath1 !== false) {
        $expectedDirectory = __DIR__ . '/' . 'tclibpdffonts';
        if (!file_exists($expectedDirectory)) {
            $expectedZip = $expectedDirectory . '.zip';
            $z = new ZipArchive();
            if ($z->open($expectedZip) === true) {
                $z->extractTo($expectedDirectory);
                $z->close();
            }
        }
        $path = realpath("$expectedDirectory/fonts");
        if ($path !== false) {
            define(
                'K_PATH_FONTS',
                $path
            );
        }
    }
}
