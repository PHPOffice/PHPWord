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

require dirname(__DIR__) . '/vendor/autoload.php';

date_default_timezone_set('UTC');

// defining base dir for tests
if (!defined('PHPWORD_TESTS_BASE_DIR')) {
    define('PHPWORD_TESTS_BASE_DIR', realpath(__DIR__));
}

if (!defined('PHPWORD_TESTS_TEMP_DIR')) {
    define('PHPWORD_TEST_TEMP_DIR', PHPWORD_TESTS_BASE_DIR . DIRECTORY_SEPARATOR . 'PhpWordTests' . DIRECTORY_SEPARATOR . '_files' . DIRECTORY_SEPARATOR . 'tmp');
}
if (!is_dir(PHPWORD_TEST_TEMP_DIR) && !@mkdir(PHPWORD_TEST_TEMP_DIR, 0777, true) && !is_dir(PHPWORD_TEST_TEMP_DIR)) {
    printf("Error: Not exists temp directory: %s\n", PHPWORD_TEST_TEMP_DIR);
    exit(1);
}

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

function phpunit10ErrorHandler(int $errno, string $errstr, string $filename, int $lineno): bool
{
    $x = error_reporting() & $errno;
    if (
        in_array(
            $errno,
            [
                E_DEPRECATED,
                E_WARNING,
                E_NOTICE,
                E_USER_DEPRECATED,
                E_USER_NOTICE,
                E_USER_WARNING,
            ],
            true
        )
    ) {
        if (0 === $x) {
            return true; // message suppressed - stop error handling
        }
        // temporary - mpdf override not working for some reason
        if (preg_match('/Function mb_\w+[(][)] is deprecated since 8[.]6/', $errstr) === 1) {
            return true;
        }

        throw new Exception("$errstr $filename $lineno");
    }

    return false; // continue error handling
}

function utf8decode(string $value, string $toEncoding = 'ISO-8859-1'): string
{
    $result = function_exists('mb_convert_encoding') ? mb_convert_encoding($value, $toEncoding, 'UTF-8') : utf8_decode($value);

    return $result === false ? '' : $result;
}

/** @param string $methodName */
function methodFound($methodName): bool
{
    return method_exists(PHPUnit\Framework\TestCase::class, $methodName);
}

if (!methodFound('setOutputCallback')) {
    ini_set('error_reporting', (string) E_ALL);
    set_error_handler('phpunit10ErrorHandler');
}
